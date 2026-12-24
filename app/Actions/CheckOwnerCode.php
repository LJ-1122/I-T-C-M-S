<?php

namespace App\Actions;

use App\Models\PlatformOwner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;

/**
 * Refuses a request without a fresh code from the owner's authenticator app.
 * Each code works once, also across the pages that ask for one.
 */
class CheckOwnerCode
{
    public function __construct(private readonly TwoFactorAuthenticationProvider $provider) {}

    public function handle(Request $request, PlatformOwner $owner): void
    {
        $code = $request->validate(['code' => ['required', 'string', 'max:10']])['code'];
        $secret = $owner->two_factor_secret;

        // Without the lock, two requests at the same moment could both use one code.
        $accepted = $secret !== null && Cache::lock("owner-code:{$owner->id}", 10)
            ->get(fn (): bool => $this->provider->verify(Fortify::currentEncrypter()->decrypt($secret), $code));

        if (! $accepted) {
            throw ValidationException::withMessages(['code' => __('auth.two_factor_invalid')]);
        }
    }
}
