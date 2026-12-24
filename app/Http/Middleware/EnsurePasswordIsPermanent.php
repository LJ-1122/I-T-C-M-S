<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * A user with a temporary password must choose their own before anything else.
 */
class EnsurePasswordIsPermanent
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expiresAt = $request->user('web')?->temporary_password_expires_at;

        // An owner may have a company account open in the same browser.
        if ($expiresAt === null || $request->routeIs('logout', 'locale.update', 'platform.*')) {
            return $next($request);
        }

        if ($expiresAt->isPast()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            Inertia::clearHistory();

            return to_route('login')->withErrors(['email' => __('auth.temporary_password_expired')]);
        }

        return $request->routeIs('temporary-password.*')
            ? $next($request)
            : to_route('temporary-password.edit');
    }
}
