<?php

namespace Tests\Feature\Platform;

use App\Enums\CompanyRole;
use App\Models\PlatformOwner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Fortify;
use PHPUnit\Framework\Attributes\TestWith;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class PlatformSignInTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_password_alone_does_not_open_the_panel(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();

        $this->signIn($owner)->assertRedirect(route('platform.two-factor'));

        $this->assertGuest('platform');
        $this->get(route('platform.dashboard'))->assertRedirect(route('platform.login'));
    }

    public function test_the_password_and_the_code_open_the_panel(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);

        $this->get(route('platform.two-factor'))
            ->assertInertia(fn (Assert $page) => $page->component('platform/TwoFactor')->where('setup', null));
        $this->post(route('platform.two-factor.store'), ['code' => $this->codeFor($owner)])
            ->assertRedirect(route('platform.dashboard'));

        $this->assertAuthenticatedAs($owner, 'platform');
        $this->assertGuest('web');
    }

    public function test_the_first_sign_in_connects_an_authenticator_app(): void
    {
        $owner = PlatformOwner::factory()->create();
        $this->signIn($owner);

        $this->get(route('platform.two-factor'))
            ->assertInertia(fn (Assert $page) => $page->has('setup.qrCode')->has('setup.key'));
        $this->assertFalse($owner->refresh()->hasEnabledTwoFactorAuthentication());

        $this->post(route('platform.two-factor.store'), ['code' => $this->codeFor($owner)])
            ->assertRedirect(route('platform.dashboard'));

        $this->assertTrue($owner->refresh()->hasEnabledTwoFactorAuthentication());
    }

    public function test_a_wrong_code_is_refused(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);

        $this->post(route('platform.two-factor.store'), ['code' => '000000'])
            ->assertSessionHasErrors(['code' => __('auth.two_factor_invalid')]);

        $this->assertGuest('platform');
    }

    public function test_the_code_page_needs_the_password_first(): void
    {
        $this->get(route('platform.two-factor'))->assertRedirect(route('platform.login'));
        $this->post(route('platform.two-factor.store'), ['code' => '123456'])->assertRedirect(route('platform.login'));
    }

    public function test_a_new_password_ends_a_half_finished_sign_in(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);
        $owner->forceFill(['password' => 'another-password', 'two_factor_confirmed_at' => null])->save();

        $this->get(route('platform.two-factor'))->assertRedirect(route('platform.login'));
        $this->post(route('platform.two-factor.store'), ['code' => $this->codeFor($owner)])
            ->assertRedirect(route('platform.login'));

        $this->assertGuest('platform');
    }

    public function test_a_wrong_password_and_a_company_account_are_refused_alike(): void
    {
        $owner = PlatformOwner::factory()->create();
        $user = User::factory()->withRole(CompanyRole::CompanyAdmin)->create();

        foreach ([[$owner->email, 'wrong'], [$user->email, 'password']] as [$email, $password]) {
            $this->post(route('platform.login.store'), ['email' => $email, 'password' => $password])
                ->assertSessionHasErrors(['email' => __('auth.failed')]);
        }
    }

    #[TestWith([CompanyRole::CompanyAdmin])]
    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_company_users_cannot_open_the_panel(CompanyRole $role): void
    {
        $this->actingAs(User::factory()->withRole($role)->create())
            ->get(route('platform.dashboard'))
            ->assertRedirect(route('platform.login'));
    }

    public function test_an_owner_cannot_open_a_company_dashboard(): void
    {
        $this->actingAs(PlatformOwner::factory()->withTwoFactor()->create(), 'platform');
        auth()->shouldUse('web');

        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_sign_in_attempts_are_limited(): void
    {
        $owner = PlatformOwner::factory()->create();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('platform.login.store'), ['email' => $owner->email, 'password' => 'wrong']);
        }

        $this->signIn($owner)->assertTooManyRequests();
    }

    public function test_the_command_creates_an_owner_and_resets_an_existing_one(): void
    {
        $this->artisan('platform-owner:save', ['email' => 'Owner@Ticklink.test'])
            ->expectsQuestion('Password', 'a-long-first-password')
            ->assertSuccessful();
        $owner = PlatformOwner::sole();
        $owner->forceFill(['two_factor_secret' => 'old', 'two_factor_confirmed_at' => now()])->save();

        $this->artisan('platform-owner:save', ['email' => 'owner@ticklink.test'])
            ->expectsQuestion('Password', 'a-long-second-password')
            ->assertSuccessful();

        $this->assertSame('owner@ticklink.test', PlatformOwner::sole()->email);
        $this->assertFalse(PlatformOwner::sole()->hasEnabledTwoFactorAuthentication());
        $this->signIn($owner, 'a-long-second-password')->assertRedirect(route('platform.two-factor'));
    }

    public function test_a_new_password_keeps_the_name_of_the_owner(): void
    {
        $save = fn (array $options) => $this->artisan('platform-owner:save', ['email' => 'owner@ticklink.test', ...$options])
            ->expectsQuestion('Password', 'a-long-first-password')
            ->assertSuccessful()
            ->run();

        $save([]);
        $this->assertSame('TickLink', PlatformOwner::sole()->name);
        $save(['--name' => 'Laith']);
        $save([]);
        $this->assertSame('Laith', PlatformOwner::sole()->name);
    }

    public function test_the_codes_tried_for_one_owner_are_limited_from_any_address(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->tryCodeFrom("203.0.113.{$attempt}", '000000')->assertSessionHasErrors('code');
        }

        $this->tryCodeFrom('203.0.113.99', $this->codeFor($owner))->assertTooManyRequests();
        $this->assertGuest('platform');
    }

    public function test_the_codes_of_one_owner_are_limited_per_hour_across_both_pages(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $company = User::factory()->withRole(CompanyRole::CompanyAdmin)->create()->tenant_id;
        $this->signIn($owner);

        for ($attempt = 1; $attempt <= 10; $attempt++) {
            $this->tryCodeFrom("203.0.113.{$attempt}", '000000')->assertSessionHasErrors('code');
            $this->travel(20)->seconds();
        }

        $this->actingAs($owner, 'platform');

        for ($attempt = 11; $attempt <= 20; $attempt++) {
            $this->post(route('platform.companies.admin-password', $company), ['code' => '000000'])->assertSessionHasErrors('code');
            $this->travel(20)->seconds();
        }

        $this->post(route('platform.companies.admin-password', $company), ['code' => $this->codeFor($owner)])->assertTooManyRequests();
        $this->tryCodeFrom('203.0.113.99', $this->codeFor($owner))->assertTooManyRequests();

        // Another owner, in their own browser.
        $other = PlatformOwner::factory()->withTwoFactor()->create();
        $this->flushSession();
        $this->actingAs($other, 'platform')->post(route('platform.companies.admin-password', $company), ['code' => $this->codeFor($other)])->assertSessionHasNoErrors()->assertRedirect(route('platform.dashboard'));

        $this->travel(1)->hours();
        $this->flushSession();
        $this->actingAs($owner, 'platform')->post(route('platform.companies.admin-password', $company), ['code' => $this->codeFor($owner)])->assertSessionHasNoErrors()->assertRedirect(route('platform.dashboard'));
    }

    public function test_a_sign_in_started_with_an_old_password_does_not_use_up_the_tries_of_the_owner(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);
        $owner->forceFill(['password' => 'another-password'])->save();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->tryCodeFrom("203.0.113.{$attempt}", '000000')->assertRedirect(route('platform.login'));
        }

        $this->flushSession();
        $this->signIn($owner, 'another-password');
        $this->post(route('platform.two-factor.store'), ['code' => $this->codeFor($owner)])->assertRedirect(route('platform.dashboard'));
    }

    public function test_the_sign_in_page_clears_the_pages_of_the_previous_account(): void
    {
        $this->get(route('platform.login'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['clearHistory'] ?? false));
    }

    public function test_a_code_works_only_once(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);
        $code = $this->codeFor($owner);
        $this->post(route('platform.two-factor.store'), ['code' => $code])->assertRedirect(route('platform.dashboard'));
        $this->post(route('platform.logout'));

        $this->signIn($owner);
        $this->post(route('platform.two-factor.store'), ['code' => $code])->assertSessionHasErrors('code');

        $this->assertGuest('platform');
    }

    public function test_a_new_password_ends_an_open_session(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();
        $this->signIn($owner);
        $this->post(route('platform.two-factor.store'), ['code' => $this->codeFor($owner)]);
        $this->get(route('platform.dashboard'))->assertOk();

        $owner->forceFill(['password' => 'another-password'])->save();
        auth()->forgetGuards();

        $this->get(route('platform.dashboard'))->assertRedirect(route('platform.login'));
        $this->assertGuest('platform');
    }

    public function test_signing_out_closes_the_panel_and_its_history(): void
    {
        $owner = PlatformOwner::factory()->withTwoFactor()->create();

        $this->actingAs($owner, 'platform')->post(route('platform.logout'))->assertRedirect(route('platform.login'))->assertSessionHas('inertia.clear_history', true);

        $this->assertGuest('platform');
        $this->get(route('platform.login'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['clearHistory']));
        $this->get(route('platform.dashboard'))->assertRedirect(route('platform.login'));
    }

    public function test_the_authenticator_key_leaves_the_browser_history_after_the_first_code(): void
    {
        $owner = PlatformOwner::factory()->create();
        $this->signIn($owner);
        $this->get(route('platform.two-factor'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['encryptHistory']));
        $this->post(route('platform.two-factor.store'), ['code' => $this->codeFor($owner)]);

        $this->get(route('platform.dashboard'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['clearHistory']));
    }

    public function test_the_panel_address_is_not_opened_for_a_company_user_who_signs_in_next(): void
    {
        $user = User::factory()->withRole(CompanyRole::CompanyAdmin)->create();
        $this->get(route('platform.dashboard'))->assertRedirect(route('platform.login'));
        $this->get(route('platform.login'))->assertOk();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard', absolute: false));
    }

    private function tryCodeFrom(string $address, string $code): TestResponse
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $address])->post(route('platform.two-factor.store'), ['code' => $code]);
    }

    private function signIn(PlatformOwner $owner, string $password = 'password'): TestResponse
    {
        return $this->post(route('platform.login.store'), ['email' => $owner->email, 'password' => $password]);
    }

    private function codeFor(PlatformOwner $owner): string
    {
        return app(Google2FA::class)->getCurrentOtp(Fortify::currentEncrypter()->decrypt((string) $owner->refresh()->two_factor_secret));
    }
}
