<?php

namespace Tests\Feature\Auth;

use App\Enums\CompanyRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $user = User::factory()->create();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    /* @chisel-2fa */
    public function test_users_with_two_factor_enabled_are_redirected_to_two_factor_challenge()
    {
        $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]);

        $user = User::factory()->withTwoFactor()->create();

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('two-factor.login'));
        $response->assertSessionHas('login.id', $user->id);
        $this->assertGuest();
    }
    /* @end-chisel-2fa */

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_users_are_rate_limited()
    {
        $user = User::factory()->create();

        RateLimiter::increment(md5('login'.implode('|', [$user->email, '127.0.0.1'])), amount: 5);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertTooManyRequests();
    }

    public function test_a_list_in_place_of_an_email_is_refused(): void
    {
        $this->post(route('login.store'), ['email' => ['admin@example.com'], 'password' => 'password'])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_the_sign_in_page_clears_the_pages_of_the_previous_account(): void
    {
        $user = User::factory()->withRole(CompanyRole::CompanyAdmin)->create();
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
        $this->get(route('dashboard.company-admin'))->assertOk();

        // The password changes on another device, so this session ends without signing out.
        $user->forceFill(['password' => 'another-password'])->save();
        auth()->forgetGuards();
        $this->get(route('dashboard.company-admin'))->assertRedirect(route('login'));

        $this->get(route('login'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['clearHistory'] ?? false));
    }

    public function test_signing_out_makes_the_browser_forget_the_pages_that_were_open(): void
    {
        $user = User::factory()->withRole(CompanyRole::CompanyAdmin)->create();

        $this->actingAs($user)->get(route('dashboard.company-admin'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['encryptHistory']));
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $this->assertTrue($page->toArray()['clearHistory']));
    }
}
