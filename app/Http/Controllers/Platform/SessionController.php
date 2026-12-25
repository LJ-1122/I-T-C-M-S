<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\PlatformOwner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SessionController extends Controller
{
    /**
     * The session key of an owner whose password was right, and who still has to enter a code.
     */
    public const PENDING_OWNER = 'platform.pending_owner';

    public function create(Request $request): Response|RedirectResponse
    {
        // The panel's address must not open for a company user who signs in later in this browser.
        $request->session()->forget('url.intended');

        if (Auth::guard('platform')->check()) {
            return to_route('platform.dashboard');
        }

        // A session can also end without signing out, such as after a new password. The Back
        // button must not show the pages of that owner.
        Inertia::clearHistory();

        return Inertia::render('platform/Login');
    }

    /**
     * Check the password. The owner is signed in only after the second step.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = Str::lower($credentials['email']);

        if (! Auth::guard('platform')->validate($credentials)) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        $owner = PlatformOwner::query()->where('email', $credentials['email'])->firstOrFail();

        // With the password's hash, so a new password also ends a half-finished sign-in.
        $request->session()->regenerate();
        $request->session()->put(self::PENDING_OWNER, ['id' => $owner->id, 'password' => $owner->password]);

        return to_route('platform.two-factor');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('platform')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Inertia::clearHistory();

        return to_route('platform.login');
    }
}
