<?php

namespace Tests\Feature;

use App\Models\CompanyInvitation;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class IssueCompanyInvitationCommandTest extends TestCase
{
    use RefreshDatabase;

    private const CODE_PATTERN = '/\b(?:[2-9A-HJ-NP-Z]{4}-){5}[2-9A-HJ-NP-Z]{4}\b/';

    public function test_it_stores_only_the_hash_and_prints_a_registration_link_once()
    {
        $expires = now()->addDays(7)->startOfMinute();

        $exitCode = Artisan::call('company-invitations:issue', [
            'email' => 'Owner@Horizon.test',
            '--expires' => $expires->toIso8601String(),
            '--issued-by' => 'platform-ops',
        ]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertSame(1, preg_match_all(self::CODE_PATTERN, $output, $matches));
        $code = $matches[0][0];
        $this->assertStringContainsString(route('register', ['invitation' => $code]), $output);

        $invitation = CompanyInvitation::sole();
        $this->assertSame(hash('sha256', str_replace('-', '', $code)), $invitation->code_hash);
        $this->assertSame('owner@horizon.test', $invitation->email);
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

    public function test_an_invitation_from_ticklink_lasts_seven_days_by_default(): void
    {
        $this->freezeSecond();

        $this->artisan('company-invitations:issue', ['email' => 'owner@horizon.test'])->assertSuccessful();

        $invitation = CompanyInvitation::sole();
        $this->assertTrue($invitation->expires_at->equalTo(now()->addDays(7)));
        $this->assertSame('TickLink', $invitation->issued_by);
    }

    public function test_it_asks_for_the_email_when_it_is_missing(): void
    {
        $this->artisan('company-invitations:issue')
            ->expectsQuestion('Email address of the Company Admin', 'owner@horizon.test')
            ->assertSuccessful();

        $this->assertSame('owner@horizon.test', CompanyInvitation::sole()->email);
    }

    #[TestWith(['not-an-email'])]
    #[TestWith(['Taken@Horizon.test'])]
    public function test_it_refuses_an_invalid_or_registered_email(string $email): void
    {
        User::factory()->create(['email' => 'taken@horizon.test']);

        $this->artisan('company-invitations:issue', ['email' => $email])->assertFailed();

        $this->assertSame(0, CompanyInvitation::count());
    }

    public function test_each_issued_code_is_different()
    {
        $options = ['email' => 'owner@horizon.test', '--expires' => now()->addDay()->toIso8601String(), '--issued-by' => 'platform-ops'];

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
        $this->artisan('company-invitations:issue', ['email' => 'owner@horizon.test', ...$options])->assertFailed();

        $this->assertSame(0, CompanyInvitation::count());
    }

    /**
     * @return array<string, array{array<string, string>}>
     */
    public static function invalidOptions(): array
    {
        return [
            'unparseable expiry' => [['--expires' => 'not-a-date', '--issued-by' => 'platform-ops']],
            'expiry without a timezone' => [['--expires' => '2999-01-01 00:00', '--issued-by' => 'platform-ops']],
            'ISO expiry without a timezone' => [['--expires' => '2999-01-01T00:00:00', '--issued-by' => 'platform-ops']],
            'expiry with a timezone name' => [['--expires' => '2999-01-01 00:00 Asia/Riyadh', '--issued-by' => 'platform-ops']],
            'impossible date' => [['--expires' => '2999-02-30T00:00:00Z', '--issued-by' => 'platform-ops']],
            'expiry in the past' => [['--expires' => '2000-01-01T00:00:00Z', '--issued-by' => 'platform-ops']],
            'empty issuer' => [['--expires' => '2999-01-01T00:00:00Z', '--issued-by' => '']],
        ];
    }

    public function test_an_expiry_without_a_timezone_explains_the_required_format()
    {
        $this->artisan('company-invitations:issue', [
            'email' => 'owner@horizon.test',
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
            'email' => 'owner@horizon.test',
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
        Artisan::call('company-invitations:issue', [
            'email' => 'owner@horizon.test',
            '--expires' => now()->addDay()->toIso8601String(),
            '--issued-by' => 'platform-ops',
        ]);
        preg_match(self::CODE_PATTERN, Artisan::output(), $matches);

        $this->post(route('register.store'), [
            'invitation_code' => $matches[0],
            'company_name' => 'Horizon Telecom',
            'name' => 'Test Admin',
            'email' => 'owner@horizon.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertAuthenticated();
        $this->assertNotNull(CompanyInvitation::sole()->used_by_tenant_id);
    }
}
