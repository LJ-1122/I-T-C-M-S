<?php

namespace Tests\Feature\Auth;

use App\Actions\IssueTemporaryPassword;
use App\Enums\CompanyRole;
use App\Models\User;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class GoogleSignInTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    private const GOOGLE_ID = '110169484474386276334';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'http://localhost',
            'services.google.client_id' => 'client-id',
            'services.google.client_secret' => 'client-secret',
        ]);
    }

    public function test_the_button_and_the_routes_exist_only_with_google_keys(): void
    {
        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page->where('canUseGoogle', true));
        $this->get(route('password.request'))->assertInertia(fn (Assert $page) => $page->where('canUseGoogle', true));

        config(['services.google.client_secret' => null]);

        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page->where('canUseGoogle', false));
        $this->get(route('password.request'))->assertInertia(fn (Assert $page) => $page->where('canUseGoogle', false));
        $this->get(route('google.redirect'))->assertNotFound();
        $this->get(route('google.callback', ['code' => 'x']))->assertNotFound();
        $this->confirmed($this->connectedUser())->post(route('google.connect'))->assertNotFound();
        $this->delete(route('google.disconnect'))->assertNotFound();
        $this->get(route('google.callback'))->assertNotFound();
    }

    public function test_the_company_admin_dashboard_suggests_google_until_it_is_connected(): void
    {
        $admin = $this->userInTenant();
        $isSuggested = fn (): bool => $this->actingAs($admin)->get(route('dashboard.company-admin'))->inertiaProps('suggestGoogle');

        $this->assertTrue($isSuggested());

        $admin->forceFill(['google_id' => self::GOOGLE_ID])->save();
        $this->assertFalse($isSuggested());

        $admin->forceFill(['google_id' => null])->save();
        config(['services.google.client_secret' => null]);
        $this->assertFalse($isSuggested());
    }

    public function test_google_receives_only_what_it_needs_and_the_answer_is_bound_to_this_browser(): void
    {
        $location = (string) $this->get(route('google.redirect'))->assertRedirect()->headers->get('Location');
        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

        $this->assertStringStartsWith('https://accounts.google.com/', $location);
        $this->assertSame('http://localhost/auth/google/callback', $query['redirect_uri']);
        $this->assertSame('openid email', $query['scope']);
        $this->assertSame('select_account', $query['prompt']);
        $this->assertSame(session('state'), $query['state']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertStringNotContainsString('client-secret', $location);
    }

    public function test_a_connected_user_signs_in(): void
    {
        $user = $this->connectedUser();
        $sessionId = session()->getId();

        $this->answerFromGoogle()->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId, session()->getId());
    }

    public function test_the_same_email_address_is_not_enough_to_enter_an_account(): void
    {
        $user = User::factory()->create(['email' => 'rami@example.com']);

        $this->answerFromGoogle(['email' => 'rami@example.com'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['google' => __('auth.google_unknown')]);

        $this->assertGuest();
        $this->assertNull($user->refresh()->google_id);
    }

    public function test_an_answer_without_an_identifier_signs_nobody_in(): void
    {
        // Every user here has an empty google_id, so a careless query would find one of them.
        User::factory()->count(2)->create();

        foreach ([null, ''] as $id) {
            $this->answerFromGoogle(['id' => $id])->assertSessionHasErrors(['google' => __('auth.google_failed')]);
            $this->assertGuest();
        }
    }

    public function test_a_user_with_two_factor_authentication_is_still_asked_for_the_code(): void
    {
        $user = User::factory()->withTwoFactor()->create();
        $user->forceFill(['google_id' => self::GOOGLE_ID])->save();

        $this->answerFromGoogle()
            ->assertRedirect(route('two-factor.login'))
            ->assertSessionHas('login.id', $user->id);
        $this->assertGuest();

        $this->post(route('two-factor.login.store'), ['recovery_code' => 'recovery-code-1'])->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_an_answer_that_this_browser_did_not_ask_for_is_refused(): void
    {
        Exceptions::fake();
        $this->connectedUser();
        $this->pressSignInWithGoogle();

        $this->get(route('google.callback', ['code' => 'code', 'state' => 'forged']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['google' => __('auth.google_failed')]);

        $this->assertGuest();
        Exceptions::assertNothingReported();
    }

    public function test_pressing_cancel_at_google_returns_to_the_sign_in_page(): void
    {
        $this->pressSignInWithGoogle();

        $this->get(route('google.callback', ['error' => 'access_denied', 'state' => session('state')]))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['google' => __('auth.google_failed')]);
    }

    public function test_the_page_says_so_when_google_does_not_answer(): void
    {
        Exceptions::fake();
        Socialite::fake('google', fn () => throw new ConnectException('Timed out', new GuzzleRequest('POST', 'token')));

        $this->get(route('google.callback', ['code' => 'code']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['google' => __('auth.google_failed')]);

        Exceptions::assertReported(ConnectException::class);
    }

    public function test_the_whole_exchange_with_google_works(): void
    {
        $user = $this->connectedUser();
        $requests = [];
        $answers = HandlerStack::create(new MockHandler([
            new GuzzleResponse(200, [], (string) json_encode(['access_token' => 'token', 'expires_in' => 3599, 'scope' => 'openid'])),
            new GuzzleResponse(200, [], (string) json_encode(['sub' => self::GOOGLE_ID, 'email' => 'someone@example.com'])),
        ]));
        $answers->push(Middleware::history($requests));
        config(['services.google.guzzle.handler' => $answers]);

        $this->pressSignInWithGoogle();
        $verifier = session('code_verifier');
        $this->get(route('google.callback', ['code' => 'the-code', 'state' => session('state')]))->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
        parse_str((string) $requests[0]['request']->getBody(), $sent);
        $this->assertSame(['the-code', $verifier, 'client-secret'], [$sent['code'], $sent['code_verifier'], $sent['client_secret']]);

        // Without a limit, a Google that hangs would hold the page and a PHP process.
        $this->assertCount(2, $requests);
        foreach ($requests as ['options' => $options]) {
            $this->assertSame([5, 10], [$options['connect_timeout'] ?? null, $options['timeout'] ?? null]);
        }
    }

    public function test_a_user_with_a_temporary_password_has_to_change_it_first(): void
    {
        $user = $this->userInTenant(CompanyRole::Technician);
        app(IssueTemporaryPassword::class)->handle($user);

        $this->confirmed($user)->post(route('google.connect'))->assertRedirect(route('temporary-password.edit'));
        $this->post(route('logout'));

        // The reset removes the Google account. Even if one were there, it would not skip the change.
        $user->forceFill(['google_id' => self::GOOGLE_ID])->save();
        $this->answerFromGoogle();
        $this->get(route('dashboard'))->assertRedirect(route('temporary-password.edit'));
    }

    public function test_a_signed_in_user_connects_a_google_account_with_any_email_address(): void
    {
        $user = $this->userInTenant();
        $other = $this->userInTenant();

        $this->confirmed($user)->post(route('google.connect'))->assertRedirectContains('https://accounts.google.com/');
        $this->answerFromGoogle(['email' => 'personal@example.com'])->assertRedirect(route('security.edit'))->assertSessionHasNoErrors();

        $this->assertSame(self::GOOGLE_ID, $user->refresh()->google_id);
        $this->assertNull($other->refresh()->google_id);
        $this->get(route('security.edit'))->assertInertia(fn (Assert $page) => $page->where('googleConnected', true));
    }

    public function test_inertia_leaves_the_page_for_google(): void
    {
        $this->confirmed($this->userInTenant())
            ->post(route('google.connect'), headers: ['X-Inertia' => 'true'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location');
    }

    public function test_connecting_and_disconnecting_need_a_recent_password(): void
    {
        $this->post(route('google.connect'))->assertRedirect(route('login'));
        $this->delete(route('google.disconnect'))->assertRedirect(route('login'));

        $user = $this->connectedUser();
        $this->actingAs($user)->post(route('google.connect'))->assertRedirect(route('password.confirm'));
        $this->delete(route('google.disconnect'))->assertRedirect(route('password.confirm'));

        $this->assertSame(self::GOOGLE_ID, $user->refresh()->google_id);
    }

    public function test_nothing_is_connected_when_google_does_not_confirm_the_person(): void
    {
        $user = $this->userInTenant();

        $this->confirmed($user)->post(route('google.connect'));
        $this->get(route('google.callback', ['error' => 'access_denied', 'state' => session('state')]))
            ->assertRedirect(route('security.edit'))
            ->assertSessionHasErrors(['google' => __('auth.google_failed')]);

        $this->assertNull($user->refresh()->google_id);
    }

    public function test_connecting_has_to_be_finished_within_ten_minutes(): void
    {
        // Somebody else may find this browser later, still open at Google's page.
        $user = $this->userInTenant();

        $this->confirmed($user)->post(route('google.connect'));
        $this->travel(11)->minutes();
        $this->answerFromGoogle()
            ->assertRedirect(route('security.edit'))
            ->assertSessionHasErrors(['google' => __('auth.google_failed')]);

        $this->assertNull($user->refresh()->google_id);
    }

    public function test_an_answer_never_connects_the_account_of_another_person(): void
    {
        $user = $this->userInTenant();

        $this->confirmed($this->userInTenant())->post(route('google.connect'));
        $this->actingAs($user);
        $this->answerFromGoogle()->assertRedirect(route('dashboard'));

        $this->assertNull($user->refresh()->google_id);
    }

    public function test_a_password_reset_in_the_meantime_wins(): void
    {
        $user = $this->userInTenant(CompanyRole::Technician);
        $this->confirmed($user)->post(route('google.connect'));

        // The Company Admin gives the person a new temporary password while Google answers.
        Socialite::fake('google', function () use ($user): GoogleUser {
            app(IssueTemporaryPassword::class)->handle($user->fresh() ?? $user);

            return GoogleUser::fake(['id' => self::GOOGLE_ID]);
        });
        $this->get(route('google.callback', ['code' => 'code']))->assertSessionHasErrors(['google' => __('auth.google_failed')]);

        $this->assertNull($user->refresh()->google_id);
    }

    public function test_a_google_account_belongs_to_one_user_only(): void
    {
        $owner = $this->connectedUser();
        $user = $this->userInTenant();

        $this->confirmed($user)->post(route('google.connect'));
        $this->answerFromGoogle()
            ->assertRedirect(route('security.edit'))
            ->assertSessionHasErrors(['google' => __('auth.google_taken')]);

        $this->assertNull($user->refresh()->google_id);
        $this->assertSame(self::GOOGLE_ID, $owner->refresh()->google_id);
    }

    public function test_an_answer_to_a_sign_in_never_connects_an_account(): void
    {
        // The person signed in with the password in another tab in the meantime.
        $user = $this->userInTenant();

        $this->actingAs($user);
        $this->answerFromGoogle()->assertRedirect(route('dashboard'));

        $this->assertNull($user->refresh()->google_id);
    }

    public function test_a_disconnected_google_account_no_longer_opens_the_account(): void
    {
        $user = $this->connectedUser();

        $this->confirmed($user)->delete(route('google.disconnect'))->assertRedirect(route('security.edit'));
        $this->assertNull($user->refresh()->google_id);

        $this->post(route('logout'));
        $this->answerFromGoogle()->assertSessionHasErrors('google');
        $this->assertGuest();
    }

    public function test_the_google_identifier_is_not_sent_to_the_browser(): void
    {
        $user = $this->connectedUser();

        $this->confirmed($user)->get(route('security.edit'))->assertOk()->assertDontSee(self::GOOGLE_ID);
    }

    public function test_the_routes_are_limited_per_ip_address(): void
    {
        for ($attempt = 1; $attempt <= 30; $attempt++) {
            $this->get(route('google.redirect'))->assertRedirect();
        }

        $this->get(route('google.callback'))->assertTooManyRequests();
    }

    private function connectedUser(): User
    {
        $user = $this->userInTenant(CompanyRole::Technician);
        $user->forceFill(['google_id' => self::GOOGLE_ID])->save();

        return $user;
    }

    /**
     * Signed in, and the password was entered again a moment ago.
     */
    private function confirmed(User $user): static
    {
        return $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);
    }

    private function pressSignInWithGoogle(): void
    {
        $this->get(route('google.redirect'))->assertRedirect();

        // Requests in one test share the driver, which would keep reading the first request.
        Socialite::forgetDrivers();
    }

    /**
     * Google sends the browser back after the person chose an account there.
     *
     * @param  array<string, mixed>  $person
     */
    private function answerFromGoogle(array $person = []): TestResponse
    {
        Socialite::fake('google', GoogleUser::fake(['id' => self::GOOGLE_ID, 'email' => 'someone@example.com', ...$person]));

        return $this->get(route('google.callback', ['code' => 'code']));
    }
}
