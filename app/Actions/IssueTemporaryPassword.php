<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Gives a person a password that works only until they choose their own.
 */
class IssueTemporaryPassword
{
    /**
     * Long enough to cover a weekend.
     */
    public const DAYS = 3;

    /**
     * Save the user with a new temporary password, and return the password. It
     * cannot be shown again, because only its hash is stored.
     *
     * The person may have lost the phone, so the authenticator app, the
     * passkeys and the Google account stop working too, and the new password
     * ends every open session.
     */
    public function handle(User $user): string
    {
        $password = Str::password(16, symbols: false);

        DB::transaction(function () use ($user, $password): void {
            // Read again and locked: save() skips a value that looks unchanged, so a Google account
            // connected a moment ago would stay. A new user has nothing to read, and is left as is.
            $user->refreshForUpdate()->forceFill([
                'password' => $password,
                'temporary_password_expires_at' => now()->addDays(self::DAYS),
                'google_id' => null,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ])->save();

            $user->passkeys()->delete();
        });

        return $password;
    }
}
