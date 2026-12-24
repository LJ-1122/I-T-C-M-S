<?php

namespace App\Models;

use App\Tenancy\BelongsToTenant;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One attempt of a technician: open, then either submitted or abandoned.
 *
 * @property int $id
 * @property int $tenant_id
 * @property int $work_order_id
 * @property int $number
 * @property int $technician_id
 * @property string|null $notes
 * @property CarbonImmutable|null $submitted_at
 * @property CarbonImmutable|null $abandoned_at
 */
class WorkOrderRound extends Model
{
    use BelongsToTenant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'immutable_datetime',
            'abandoned_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<WorkOrder, $this>
     */
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * @return HasMany<WorkOrderPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(WorkOrderPhoto::class)->orderBy('id');
    }
}
