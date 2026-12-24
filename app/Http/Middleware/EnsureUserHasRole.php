<?php

namespace App\Http\Middleware;

use App\Enums\CompanyRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Only let users with the given company role through.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user('web')?->hasRole(CompanyRole::from($role))) {
            abort(403, __('auth.forbidden'));
        }

        return $next($request);
    }
}
