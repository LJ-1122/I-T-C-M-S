<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LogoutResponse;

/**
 * After signing out, the Back button must not show the pages that were open:
 * the browser forgets the key that its history is encrypted with.
 */
class SignedOutResponse implements LogoutResponse
{
    public function toResponse($request): RedirectResponse
    {
        Inertia::clearHistory();

        return to_route('home');
    }
}
