<?php

namespace Tests\Feature;

use App\Models\CompanyInvitation;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IssueCompanyInvitationCommandTest extends TestCase
{
    use RefreshDatabase;

    private const CODE_PATTERN = '/\b(?:[2-9A-HJ-NP-Z]{4}-){5}[2-9A-HJ-NP-Z]{4}\b/';

    public function test_it_stores_only_the_hash_and_prints_the_code_once()
    {
        $expires = now()->addDays(7)->startOfMinute();

        $exitCode = Artisan::call('company-invitations:issue', [
            '--expires' => $expires->toIso8601String(),
            '--issued-by' => 'platform-ops',
        ]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertSame(1, preg_match_all(self::CODE_PATTERN, $output, $matches));
        $code = $matches[0][0];

        $invitation = CompanyInvitation::sole();
        $this->assertSame(hash('sha256', str_replace('-', '', $code)), $invitation->code_hash);
        $this->assertSame('platform-ops', $invitation->issued_by);
        $this->assertTrue($invitation->expires_at->equalTo($expires));
        $this->assertNull($invitation->used_at);
        $this->assertNull($invitation->used_by_tenant_id);
        $this->assertArrayNotHasKey('code_hash', $invitation->toArray());

        $storedRow = (string) json_encode(DB::table('company_invitations')->first());
        $this->assertStringNotContainsString($code, $storedRow);
        $this->assertStringNotContainsString(str_replace('-', '', $code), $storedRow);

        $this->assertSame(0, Tenant::count());
        $this->assertSame(0, User::count());
    }

    public function test_each_issued_code_is_different()
    {
        $options = ['--expires' => now()->addDay()->toIso8601String(), '--issued-by' => 'platform-ops'];

        Artisan::call('company-invitations:issue', $options);
        Artisan::call('company-invitations:issue', $options);

        $this->assertSame(2, CompanyInvitation::distinct()->count('code_hash'));
    }

    /**
     * @param  array<string, string>  $options
     */
    #[DataProvider('invalidOptions')]
    public function test_it_rejects_invalid_input(array $options)
    {
        $this->artisan('company-invitations:issue', $options)->assertFailed();

        $this->assertSame(0, CompanyInvitation::count());
    }

    /**
     * @return array<string, array{array<string, string>}>
     */
    public static function invalidOptions(): array
    {
        return [
            'missing expiry' => [['--issued-by' => 'platform-ops']],
            'unparseable expiry' => [['--expires' => 'not-a-date', '--issued-by' => 'platform-ops']],
            'expiry without a timezone' => [['--expires' => '2999-01-01 00:00', '--issued-by' => 'platform-ops']],
            'ISO expiry without a timezone' => [['--expires' => '2999-01-01T00:00:00', '--issued-by' => 'platform-ops']],
            'expiry with a timezone name' => [['--expires' => '2999-01-01 00:00 Asia/Riyadh', '--issued-by' => 'platform-ops']],
            'impossible date' => [['--expires' => '2999-02-30T00:00:00Z', '--issued-by' => 'platform-ops']],
            'expiry in the past' => [['--expires' => '2000-01-01T00:00:00Z', '--issued-by' => 'platform-ops']],
            'missing issuer' => [['--expires' => '2999-01-01T00:00:00Z']],
        ];
    }

    public function test_an_expiry_without_a_timezone_explains_the_required_format()
    {
        $this->artisan('company-invitations:issue', [
            '--expires' => '2999-01-31 23:59',
            '--issued-by' => 'platform-ops',
        ])
            ->expectsOutputToContain('ISO 8601 date-time with a timezone offset')
            ->assertFailed();
    }

    /**
     * @param  string  $input  Expiry as typed by the operator.
     * @param  string  $storedUtc  Raw value expected in the database.
     * @param  string  $displayed  Interpretation the command must echo back.
     */
    #[DataProvider('timezoneAwareExpiries')]
    public function test_timezone_aware_expiry_is_stored_in_utc(string $input, string $storedUtc, string $displayed)
    {
        Artisan::call('company-invitations:issue', [
            '--expires' => $input,
            '--issued-by' => 'platform-ops',
        ]);
        $output = Artisan::output();

        $this->assertSame($storedUtc, DB::table('company_invitations')->value('expires_at'));
        $this->assertTrue(CompanyInvitation::sole()->expires_at->equalTo($input));
        $this->assertStringContainsString("Expires: {$displayed} ({$storedUtc} UTC)", $output);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function timezoneAwareExpiries(): array
    {
        return [
            'Riyadh offset' => ['2999-01-31T23:59:00+03:00', '2999-01-31 20:59:00', '2999-01-31 23:59:00 +03:00'],
            'negative offset across midnight' => ['2999-01-31T22:30-05:00', '2999-02-01 03:30:00', '2999-01-31 22:30:00 -05:00'],
            'UTC indicator' => ['2999-01-31T20:59:00Z', '2999-01-31 20:59:00', '2999-01-31 20:59:00 +00:00'],
        ];
    }

    public function test_an_issued_code_can_register_a_company()
    {
        $this->seed(DatabaseSeeder::class);

        Artisan::call('company-invitations:issue', [
            '--expires' => now()->addDay()->toIso8601String(),
            '--issued-by' => 'platform-ops',
        ]);
        preg_match(self::CODE_PATTERN, Artisan::output(), $matches);

        $this->post(route('register.store'), [
            'invitation_code' => $matches[0],
            'company_name' => 'Horizon Telecom',
            'name' => 'Test Admin',
            'email' => 'admin@horizon.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertAuthenticated();
        $this->assertNotNull(CompanyInvitation::sole()->used_by_tenant_id);
    }
}
