<?php

namespace App\Http\Controllers\Platform;

use App\Actions\CheckOwnerCode;
use App\Http\Controllers\Controller;
use App\Models\PlatformOwner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;

/**
 * The second step of the owner's sign-in. The first time, the owner connects
 * an authenticator app. Without one, nobody enters the panel.
 */
class TwoFactorController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticationProvider $provider) {}

    public function create(Request $request): Response|RedirectResponse
    {
        $owner = $this->pendingOwner($request);

        if ($owner === null) {
            return to_route('platform.login');
        }

        return Inertia::render('platform/TwoFactor', [
            'setup' => $owner->hasEnabledTwoFactorAuthentication() ? null : $this->setup($owner),
        ]);
    }

    public function store(Request $request, CheckOwnerCode $checkCode): RedirectResponse
    {
        $owner = $this->pendingOwner($request);

        if ($owner === null) {
            return to_route('platform.login');
        }

        $checkCode->handle($request, $owner);

        if (! $owner->hasEnabledTwoFactorAuthentication()) {
            $owner->forceFill(['two_factor_confirmed_at' => now()])->save();
        }

        $request->session()->forget(SessionController::PENDING_OWNER);
        Auth::guard('platform')->login($owner);
        $request->session()->regenerate();
        // The Back button must not show the authenticator key again.
        Inertia::clearHistory();

        return to_route('platform.dashboard');
    }

    private function pendingOwner(Request $request): ?PlatformOwner
    {
        return PlatformOwner::query()->where($request->session()->get(SessionController::PENDING_OWNER, ['id' => null]))->first();
    }

    /**
     * @return array{qrCode: string, key: string}
     */
    private function setup(PlatformOwner $owner): array
    {
        if ($owner->two_factor_secret === null) {
            $owner->forceFill([
                'two_factor_secret' => Fortify::currentEncrypter()->encrypt($this->provider->generateSecretKey()),
            ])->save();
        }

        return [
            'qrCode' => $owner->twoFactorQrCodeSvg(),
            'key' => Fortify::currentEncrypter()->decrypt((string) $owner->two_factor_secret),
        ];
    }
}
