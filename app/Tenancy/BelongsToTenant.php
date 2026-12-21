<?php

namespace App\Tenancy;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * For every business model: queries see only the current company's rows,
 * new rows get the current company, and no row moves to another company.
 *
 * The write checks run as model events, so code that skips events, such as
 * seeders with WithoutModelEvents or saveQuietly(), must set tenant_id itself.
 * Never list tenant_id in $fillable.
 *
 * @property int $tenant_id
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function (Model $model): void {
            $current = app(CurrentTenant::class)->id();

            if ($model->getAttribute('tenant_id') === null) {
                $model->setAttribute('tenant_id', $current);
            } elseif ((int) $model->getAttribute('tenant_id') !== $current) {
                throw new TenantMismatchException('A row cannot be created for another company.');
            }
        });

        static::updating(function (Model $model): void {
            if ($model->isDirty('tenant_id')) {
                throw new TenantMismatchException('A row cannot move to another company.');
            }
        });
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
