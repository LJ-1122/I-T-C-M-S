<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Closure;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sign-in with a Google account that the user connected before.
 *
 * A Google account opens an account here only after its user connected it while
 * signed in. The same email address is never enough: an address can pass to
 * another person, and Google's identifier cannot.
 */
class GoogleController extends Controller implements HasMiddleware
{
    /**
     * Holds the user who pressed "connect", and until when Google's answer counts.
     */
    private const CONNECTING = 'google.connecting';

    /**
     * Short, because somebody else may find this browser later, still open at
     * Google's page.
     */
    private const MINUTES_TO_CONNECT = 10;

    /**
     * Without the keys from Google, the button and the routes do not exist.
     */
    public static function isAvailable(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    /**
     * @return array<int, Closure>
     */
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next): mixed {
                abort_unless(self::isAvailable(), 404);

                return $next($request);
            },
        ];
    }

    public function redirect(): Response
    {
        return $this->askGoogle();
    }

    /**
     * A POST request, so that another website cannot start it.
     */
    public function connect(Request $request): Response
    {
        $request->session()->put(self::CONNECTING, [
            'user' => $request->user('web')?->id,
            'until' => now()->addMinutes(self::MINUTES_TO_CONNECT)->timestamp,
        ]);

        return Inertia::location($this->askGoogle());
    }

    /**
     * Google sends the browser here after both of them.
     */
    public function callback(Request $request): RedirectResponse|LoginResponse
    {
        $user = $request->user('web');
        $connecting = $request->session()->pull(self::CONNECTING);

        if ($user === null) {
            return $this->signIn($request);
        }

        // Without their own mark, this is an old sign-in and the person is already signed in.
        if (($connecting['user'] ?? null) !== $user->id) {
            return to_route('dashboard');
        }

        return now()->timestamp > $connecting['until']
            ? $this->notConnected('auth.google_failed')
            : $this->save($request, $user);
    }

    public function disconnect(Request $request): RedirectResponse
    {
        $request->user('web')?->forceFill(['google_id' => null])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.google_disconnected')]);

        return to_route('security.edit');
    }

    private function signIn(Request $request): RedirectResponse|LoginResponse
    {
        $googleId = $this->identifier($request);

        if ($googleId === null) {
            return to_route('login')->withErrors(['google' => __('auth.google_failed')]);
        }

        $user = User::query()->where('google_id', $googleId)->first();

        if ($user === null) {
            return to_route('login')->withErrors(['google' => __('auth.google_unknown')]);
        }

        // Google replaces the password only. Fortify's own page asks for the code.
        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put(['login.id' => $user->id, 'login.remember' => false]);
            TwoFactorAuthenticationChallenged::dispatch($user);

            return to_route('two-factor.login');
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return app(LoginResponse::class);
    }

    private function save(Request $request, User $user): RedirectResponse
    {
        $googleId = $this->identifier($request);

        if ($googleId === null) {
            return $this->notConnected('auth.google_failed');
        }

        try {
            // The unique index decides, because two users may connect the same Google account at
            // the same moment. The password must still be the same one: a new temporary password
            // removes the Google account, and this must not bring it back.
            $saved = DB::transaction(fn (): int => User::query()
                ->whereKey($user->id)
                ->where('password', $user->password)
                ->update(['google_id' => $googleId]));
        } catch (UniqueConstraintViolationException) {
            return $this->notConnected('auth.google_taken');
        }

        if ($saved === 0) {
            return $this->notConnected('auth.google_failed');
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.google_connected')]);

        return to_route('security.edit');
    }

    private function notConnected(string $reason): RedirectResponse
    {
        return to_route('security.edit')->withErrors(['google' => __($reason)]);
    }

    private function askGoogle(): Response
    {
        return $this->google()
            // The smallest request that Google accepts: no name and no picture.
            ->setScopes(['openid', 'email'])
            // A shared computer may be signed in to somebody else's Google account.
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Google's identifier of the person, or null when Google did not confirm
     * one: the person cancelled, the answer is old or forged, or Google does
     * not answer.
     */
    private function identifier(Request $request): ?string
    {
        if (! $request->filled('code')) {
            return null;
        }

        try {
            return $this->google()->user()->getId() ?: null;
        } catch (InvalidStateException) {
            return null;
        } catch (GuzzleException $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * Socialite checks the state itself. PKCE also ties Google's code to this
     * browser, as the OAuth security guidance (RFC 9700) recommends.
     *
     * @return GoogleProvider
     */
    private function google(): Provider
    {
        /** @var GoogleProvider $google */
        $google = Socialite::driver('google');

        return $google->enablePKCE();
    }
}
