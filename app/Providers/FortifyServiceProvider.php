<?php

namespace App\Providers;

/* @chisel-registration */

use App\Actions\Fortify\CreateNewUser;
/* @end-chisel-registration */
use App\Actions\Fortify\ResetUserPassword;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Platform\SessionController;
use App\Http\Responses\PasswordLinkRequestedResponse;
use App\Http\Responses\SignedOutResponse;
use App\Models\CompanyInvitation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LogoutResponse::class, SignedOutResponse::class);
        $this->app->singleton(SuccessfulPasswordResetLinkRequestResponse::class, PasswordLinkRequestedResponse::class);
        $this->app->singleton(FailedPasswordResetLinkRequestResponse::class, PasswordLinkRequestedResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
        $this->throttleForms();
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        /* @chisel-registration */
        Fortify::createUsersUsing(CreateNewUser::class);
        /* @end-chisel-registration */
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(function (Request $request) {
            // A session can also end without signing out, such as after a new password on another
            // device. The Back button must not show the pages of that account.
            Inertia::clearHistory();

            return Inertia::render('auth/Login', [
                'canResetPassword' => Features::enabled(Features::resetPasswords()),
                'canUseGoogle' => GoogleController::isAvailable(),
                'status' => $request->session()->get('status'),
            ]);
        });

        Fortify::resetPasswordView($this->resetPasswordPage(...));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
            // Without an email service, the page says whom to ask in place of promising a link.
            'sendsEmail' => ! in_array(config('mail.default'), ['log', 'array'], true),
            'whatsappNumber' => HomeController::whatsappNumber(),
            'canUseGoogle' => GoogleController::isAvailable(),
        ]));

        /* @chisel-email-verification */
        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/VerifyEmail', [
            'status' => $request->session()->get('status'),
        ]));
        /* @end-chisel-email-verification */

        /* @chisel-registration */
        Fortify::registerView($this->registrationPage(...));
        /* @end-chisel-registration */

        /* @chisel-2fa */
        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/TwoFactorChallenge'));
        /* @end-chisel-2fa */

        /* @chisel-password-confirmation */
        Fortify::confirmPasswordView(fn () => Inertia::render('auth/ConfirmPassword'));
        /* @end-chisel-password-confirmation */
    }

    private function resetPasswordPage(Request $request): Response
    {
        $response = Inertia::render('auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ])->toResponse($request);

        // The address holds the token, so the browser must not send it anywhere.
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }

    /* @chisel-registration */
    /**
     * The registration page. An invitation link opens it with the code filled in.
     */
    private function registrationPage(Request $request): Response
    {
        $code = $request->query('invitation');
        $invitation = is_string($code) ? CompanyInvitation::findUsable($code) : null;

        $response = Inertia::render('auth/Register', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
            'invitation' => $invitation === null ? null : ['code' => $code, 'email' => $invitation->email],
            'invitationInvalid' => $code !== null && $invitation === null,
        ])->toResponse($request);

        // The address holds the code, so the browser must not send it to other websites.
        $response->headers->set('Referrer-Policy', 'same-origin');

        return $response;
    }
    /* @end-chisel-registration */

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        /* @chisel-2fa */
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
        /* @end-chisel-2fa */

        /* @chisel-registration */
        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
        /* @end-chisel-registration */

        RateLimiter::for('password-reset', fn (Request $request): Limit => Limit::perMinute(5)->by((string) $request->ip()));

        RateLimiter::for('google', fn (Request $request): Limit => Limit::perMinute(30)->by((string) $request->ip()));

        // The owner's password and code share this limit.
        RateLimiter::for('platform', fn (Request $request): Limit => Limit::perMinute(5)->by((string) $request->ip()));

        // The codes tried for one owner, from any address and on every page that asks for one.
        RateLimiter::for('owner-code', function (Request $request): array {
            $owner = $request->routeIs('platform.two-factor.store')
                ? $request->session()->get(SessionController::PENDING_OWNER)
                : $request->user('platform')?->only(['id', 'password']);

            if ($owner === null) {
                return [];
            }

            // With the password's hash, so that a sign-in started with an old password cannot
            // use up the tries of the owner.
            $key = "{$owner['id']}|{$owner['password']}";

            return [
                Limit::perMinute(5)->by("minute:{$key}"),
                Limit::perHour(20)->by("hour:{$key}"),
            ];
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower((string) $request->string(Fortify::username(), strict: true)).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        /* @chisel-passkeys */
        RateLimiter::for('passkeys', function (Request $request) {
            return Limit::perMinute(10)->by(
                ((string) $request->string('credential.id', strict: true) ?: $request->session()->getId()).'|'.$request->ip(),
            );
        });
        /* @end-chisel-passkeys */
    }

    /**
     * Throttle the forms that Fortify leaves without a limit.
     *
     * The throttle is attached to Fortify's own routes instead of defining
     * them again. Name lookups are refreshed first because Fortify names its
     * routes after adding them. The guard keeps the throttle from being added
     * twice when routes come from the route cache.
     */
    private function throttleForms(): void
    {
        $this->app->booted(function (): void {
            $routes = Route::getRoutes();
            $routes->refreshNameLookups();

            foreach (['register.store' => 'register', 'password.email' => 'password-reset', 'password.update' => 'password-reset'] as $name => $limiter) {
                $route = $routes->getByName($name);

                if ($route !== null && ! in_array("throttle:{$limiter}", $route->middleware(), true)) {
                    $route->middleware("throttle:{$limiter}");
                }
            }
        });
    }
}
