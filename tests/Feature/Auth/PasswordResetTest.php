<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::resetPasswords());
    }

    public function test_reset_password_link_screen_can_be_rendered()
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
    }

    public function test_reset_password_link_can_be_requested()
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_screen_can_be_rendered()
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get(route('password.reset', $notification->token));

            $response->assertOk();

            return true;
        });
    }

    public function test_the_reset_link_is_not_sent_to_other_websites(): void
    {
        $this->get(route('password.reset', 'token'))->assertOk()->assertHeader('Referrer-Policy', 'no-referrer');
    }

    public function test_password_can_be_reset_with_valid_token()
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post(route('password.update'), [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }

    public function test_password_cannot_be_reset_with_invalid_token(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_asking_for_a_link_does_not_tell_whether_the_email_has_an_account(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        // The second request of the same user is one that the broker refuses.
        foreach ([$user->email, $user->email, 'nobody@example.com'] as $email) {
            $this->from(route('password.request'))
                ->post(route('password.email'), ['email' => $email])
                ->assertRedirect(route('password.request'))
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', __('passwords.sent'));
        }

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_a_wrong_link_does_not_tell_whether_the_email_has_an_account(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'nobody@example.com'] as $email) {
            $this->post(route('password.update'), [
                'token' => 'invalid-token',
                'email' => $email,
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])->assertSessionHasErrors(['email' => 'This link is wrong or has expired. Ask for a new one.']);
        }
    }

    public function test_both_forms_are_limited_per_ip_address(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('password.email'), ['email' => "nobody{$attempt}@example.com"])->assertRedirect();
        }

        $this->post(route('password.email'), ['email' => 'nobody@example.com'])->assertTooManyRequests();
        $this->post(route('password.update'), [])->assertTooManyRequests();
    }

    public function test_the_page_promises_a_link_only_when_email_is_sent(): void
    {
        config(['services.whatsapp.number' => '+962 7 0000 0000']);

        foreach (['log' => false, 'smtp' => true] as $mailer => $sendsEmail) {
            config(['mail.default' => $mailer]);
            $this->get(route('password.request'))->assertInertia(fn (Assert $page) => $page
                ->component('auth/ForgotPassword')
                ->where('sendsEmail', $sendsEmail)
                ->where('whatsappNumber', '962700000000'));
        }
    }
}
