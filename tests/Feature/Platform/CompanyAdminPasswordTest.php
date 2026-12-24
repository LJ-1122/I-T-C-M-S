<?php

namespace Tests\Feature\Platform;

use App\Enums\CompanyRole;
use App\Models\PlatformOwner;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Testing\TestResponse;
use Laravel\Fortify\Fortify;
use PHPUnit\Framework\Attributes\TestWith;
use PragmaRX\Google2FA\Google2FA;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class CompanyAdminPasswordTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    private PlatformOwner $owner;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->admin = $this->userInTenant();
    }

    public function test_a_locked_out_company_admin_gets_a_password_that_works_until_they_choose_their_own(): void
    {
        $this->issue()->assertRedirect(route('platform.dashboard'))->assertSessionHasNoErrors();
        $credentials = session('inertia.flash_data')['credentials'];
        $this->assertSame([$this->admin->name, $this->admin->email], [$credentials['name'], $credentials['email']]);
        $this->assertEqualsWithDelta(now()->addDays(3), $this->admin->refresh()->temporary_password_expires_at, 5);
        $this->leaveThePanel();

        $this->post(route('login.store'), ['email' => $this->admin->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->post(route('login.store'), ['email' => $this->admin->email, 'password' => $credentials['password']])->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($this->admin, 'web');
        $this->get(route('dashboard.company-admin'))->assertRedirect(route('temporary-password.edit'));

        $this->put(route('temporary-password.update'), [
            'password' => 'three quiet green ladders', 'password_confirmation' => 'three quiet green ladders',
        ])->assertSessionHasNoErrors();
        $this->get(route('dashboard.company-admin'))->assertOk();
    }

    public function test_the_old_ways_in_stop_working(): void
    {
        $this->admin->forceFill([
            'google_id' => '110169484474386276334',
            'two_factor_secret' => encrypt('secret'),
            'two_factor_recovery_codes' => encrypt('[]'),
            'two_factor_confirmed_at' => now(),
        ])->save();
        $this->admin->passkeys()->forceCreate(['name' => 'Phone', 'credential_id' => 'abc', 'credential' => []]);

        $this->issue()->assertSessionHasNoErrors();

        $this->admin->refresh();
        $this->assertFalse(Hash::check('password', $this->admin->password));
        $this->assertFalse($this->admin->hasEnabledTwoFactorAuthentication());
        $this->assertNull($this->admin->two_factor_recovery_codes);
        $this->assertNull($this->admin->google_id);
        $this->assertSame(0, $this->admin->passkeys()->count());
    }

    public function test_a_session_that_was_open_ends(): void
    {
        $this->post(route('login.store'), ['email' => $this->admin->email, 'password' => 'password']);
        $this->get(route('dashboard.company-admin'))->assertOk();

        $this->issue()->assertSessionHasNoErrors();
        $this->leaveThePanel();

        $this->get(route('dashboard.company-admin'))->assertRedirect(route('login'));
        $this->assertGuest('web');
    }

    public function test_the_password_also_shows_in_a_browser_where_the_company_admin_was_signed_in(): void
    {
        $this->post(route('login.store'), ['email' => $this->admin->email, 'password' => 'password']);
        $this->get(route('dashboard.company-admin'))->assertOk();
        auth('platform')->login($this->owner);

        $this->issue()->assertSessionHasNoErrors();
        $password = session('inertia.flash_data')['credentials']['password'];
        // The next request reads both people from the session again.
        auth()->forgetGuards();
        auth()->shouldUse('web');

        $this->get(route('platform.dashboard'))->assertOk()->assertSee($password);
    }

    #[TestWith(['000000'])]
    #[TestWith([''])]
    #[TestWith([null])]
    #[TestWith([['1', '2']])]
    public function test_a_wrong_or_missing_code_changes_nothing(mixed $code): void
    {
        $before = $this->stored($this->admin);

        $this->issue(code: $code)->assertSessionHasErrors('code')->assertSessionMissing('inertia.flash_data');

        $this->assertSame($before, $this->stored($this->admin));
    }

    public function test_a_code_works_only_once(): void
    {
        $code = $this->codeFor($this->owner);
        $this->issue(code: $code)->assertSessionHasNoErrors();
        $before = $this->stored($this->admin);

        $this->issue(code: $code)->assertSessionHasErrors('code');

        $this->assertSame($before, $this->stored($this->admin));
    }

    public function test_the_code_of_the_sign_in_does_not_work_again(): void
    {
        $code = $this->codeFor($this->owner);
        $this->post(route('platform.login.store'), ['email' => $this->owner->email, 'password' => 'password']);
        $this->post(route('platform.two-factor.store'), ['code' => $code])->assertRedirect(route('platform.dashboard'));
        $before = $this->stored($this->admin);

        $this->issue(code: $code)->assertSessionHasErrors('code');

        $this->assertSame($before, $this->stored($this->admin));
    }

    public function test_a_code_is_refused_while_another_request_of_the_owner_is_checking_one(): void
    {
        $before = $this->stored($this->admin);
        $other = Cache::lock("owner-code:{$this->owner->id}", 10);
        $this->assertTrue($other->get());

        $this->issue()->assertSessionHasErrors('code');
        $this->assertSame($before, $this->stored($this->admin));

        $other->release();
        $this->issue()->assertSessionHasNoErrors();
    }

    public function test_the_code_of_another_owner_is_refused(): void
    {
        $before = $this->stored($this->admin);

        $this->issue(code: $this->codeFor(PlatformOwner::factory()->withTwoFactor()->create()))->assertSessionHasErrors('code');

        $this->assertSame($before, $this->stored($this->admin));
    }

    public function test_a_guest_is_refused(): void
    {
        $before = $this->stored($this->admin);

        $this->post($this->url(), ['code' => $this->codeFor($this->owner)])->assertRedirect(route('platform.login'));

        $this->assertSame($before, $this->stored($this->admin));
    }

    #[TestWith([CompanyRole::CompanyAdmin])]
    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_company_users_are_refused(CompanyRole $role): void
    {
        $before = $this->stored($this->admin);
        $this->actingAs($this->userInTenant($role, $this->admin->tenant));

        $this->post($this->url())->assertRedirect(route('platform.login'));
        $this->post($this->url(), ['code' => $this->codeFor($this->owner)])->assertRedirect(route('platform.login'));

        $this->assertSame($before, $this->stored($this->admin));
    }

    public function test_nobody_else_is_touched_whatever_the_request_says(): void
    {
        $others = [
            $this->userInTenant(),
            $this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant),
            $this->userInTenant(CompanyRole::Technician, $this->admin->tenant),
        ];
        $before = array_map($this->stored(...), $others);

        $this->issue(input: ['user_id' => $others[0]->id, 'email' => $others[0]->email, 'tenant_id' => $others[0]->tenant_id])
            ->assertSessionHasNoErrors();

        $this->assertSame($before, array_map($this->stored(...), $others));
        $this->assertNotNull($this->admin->refresh()->temporary_password_expires_at);
    }

    public function test_a_company_without_a_company_admin_is_not_found(): void
    {
        $technician = $this->userInTenant(CompanyRole::Technician);
        $before = $this->stored($technician);

        $this->issue($technician->tenant)->assertNotFound();
        $this->issue($technician->tenant, code: null)->assertNotFound();
        $this->actingAs($this->owner, 'platform')->post(route('platform.companies.admin-password', 999999))->assertNotFound();

        $this->assertSame($before, $this->stored($technician));
    }

    public function test_the_codes_tried_by_one_owner_are_limited_from_any_address(): void
    {
        $before = $this->stored($this->admin);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => "203.0.113.{$attempt}"])->issue(code: '000000')->assertSessionHasErrors('code');
        }

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.99'])->issue()->assertTooManyRequests();
        $this->assertSame($before, $this->stored($this->admin));

        $this->owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->issue()->assertSessionHasNoErrors();
    }

    public function test_the_log_says_who_and_whom_but_holds_no_password_or_email(): void
    {
        Log::spy();

        $this->issue(code: '000000');
        Log::shouldNotHaveReceived('notice');
        $this->issue()->assertSessionHasNoErrors();

        $password = session('inertia.flash_data')['credentials']['password'];
        Log::shouldHaveReceived('notice')->once()->withArgs(function (string $message, array $context) use ($password): bool {
            $this->assertSame(['owner_id' => $this->owner->id, 'tenant_id' => $this->admin->tenant_id, 'user_id' => $this->admin->id], $context);
            $this->assertStringNotContainsString($password, $message);
            $this->assertStringNotContainsString('@', $message);

            return true;
        });
    }

    public function test_the_owner_sees_who_the_company_admin_is_only_once_and_only_after_the_code(): void
    {
        $panel = fn (): TestResponse => $this->actingAs($this->owner, 'platform')->get(route('platform.dashboard'))->assertOk();

        $panel()->assertDontSee($this->admin->email);
        $this->issue(code: '000000');
        $panel()->assertDontSee($this->admin->email);

        $this->issue()->assertSessionHasNoErrors();
        $password = session('inertia.flash_data')['credentials']['password'];
        $panel()->assertSee($this->admin->email)->assertSee($password);
        $panel()->assertDontSee($this->admin->email)->assertDontSee($password);
    }

    /**
     * Press the button as the owner, with a right code unless another is given.
     *
     * @param  array<string, mixed>  $input
     */
    private function issue(?Tenant $company = null, mixed $code = 'right', array $input = []): TestResponse
    {
        return $this->actingAs($this->owner, 'platform')->post($this->url($company), [
            ...$input,
            'code' => $code === 'right' ? $this->codeFor($this->owner) : $code,
        ]);
    }

    private function url(?Tenant $company = null): string
    {
        return route('platform.companies.admin-password', $company ?? $this->admin->tenant_id);
    }

    private function codeFor(PlatformOwner $owner): string
    {
        return app(Google2FA::class)->getCurrentOtp(Fortify::currentEncrypter()->decrypt((string) $owner->two_factor_secret));
    }

    /**
     * @return array<string, mixed>
     */
    private function stored(User $user): array
    {
        return $user->fresh()?->getAttributes() ?? [];
    }

    /**
     * The next requests are those of a company user.
     */
    private function leaveThePanel(): void
    {
        auth('platform')->logout();
        auth()->forgetGuards();
        auth()->shouldUse('web');
    }
}
