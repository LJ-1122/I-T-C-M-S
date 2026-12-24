<?php

namespace App\Actions;

use App\Models\CompanyInvitation;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class IssueCompanyInvitation
{
    /**
     * How long an invitation lasts when no expiry is given.
     */
    public const DEFAULT_DAYS = 7;

    /**
     * Issue an invitation and return it with its registration link. The link
     * cannot be shown again, because only a hash of its code is stored.
     *
     * @return array{CompanyInvitation, string}
     */
    public function handle(string $email, string $issuedBy, ?CarbonImmutable $expiresAt = null): array
    {
        $code = CompanyInvitation::generateCode();

        $invitation = DB::transaction(function () use ($email, $issuedBy, $expiresAt, $code): CompanyInvitation {
            // Only the newest link of an email address works, so a link that went to the wrong person stops.
            CompanyInvitation::query()
                ->where('email', $email)
                ->whereNull('used_at')
                ->where('expires_at', '>', now())
                ->update(['expires_at' => now()]);

            $invitation = new CompanyInvitation;
            $invitation->code_hash = CompanyInvitation::hashCode($code);
            $invitation->email = $email;
            $invitation->issued_by = $issuedBy;
            // Eloquent stores the wall-clock time without converting offsets, so convert to UTC first.
            $invitation->expires_at = ($expiresAt ?? CarbonImmutable::now()->addDays(self::DEFAULT_DAYS))->utc();
            $invitation->save();

            return $invitation;
        });

        return [$invitation, route('register', ['invitation' => $code])];
    }
}
