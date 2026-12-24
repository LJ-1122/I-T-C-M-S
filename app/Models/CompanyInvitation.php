<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * A single-use invitation that allows one company to register.
 *
 * Only the SHA-256 hash of the code is stored; the raw code exists only in
 * the registration link, which is shown once. Laravel keeps the last visited
 * address in the session, so sessions are encrypted (config/session.php).
 *
 * @property int $id
 * @property string $code_hash
 * @property string|null $email
 * @property string|null $issued_by
 * @property CarbonImmutable $expires_at
 * @property CarbonImmutable|null $used_at
 * @property int|null $used_by_tenant_id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Hidden(['code_hash'])]
class CompanyInvitation extends Model
{
    /**
     * Code symbols: digits and capitals without 0/O and 1/I, so codes are easy to read aloud.
     */
    private const CODE_ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    /**
     * 24 symbols from a 32-symbol alphabet gives 120 bits of randomness.
     */
    private const CODE_LENGTH = 24;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /**
     * Lowercase, like the user emails that it is compared with.
     *
     * @return Attribute<string|null, string|null>
     */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (?string $value): ?string => $value === null ? null : Str::lower($value));
    }

    /**
     * The company that consumed this invitation.
     *
     * @return BelongsTo<Tenant, $this>
     */
    public function usedByTenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'used_by_tenant_id');
    }

    /**
     * Whether the invitation can still be used to register a company.
     */
    public function isUsable(): bool
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }

    /**
     * The invitation with this code, if it can still be used.
     */
    public static function findUsable(string $code): ?self
    {
        $invitation = self::query()->where('code_hash', self::hashCode($code))->first();

        return $invitation?->isUsable() ? $invitation : null;
    }

    /**
     * Generate a new random invitation code, formatted as XXXX-XXXX-XXXX-XXXX-XXXX-XXXX.
     */
    public static function generateCode(): string
    {
        $code = '';

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
        }

        return implode('-', str_split($code, 4));
    }

    /**
     * Hash a raw invitation code. Case, spaces and hyphens are ignored.
     */
    public static function hashCode(string $code): string
    {
        $normalized = strtoupper((string) preg_replace('/[\s-]+/', '', $code));

        return hash('sha256', $normalized);
    }
}
