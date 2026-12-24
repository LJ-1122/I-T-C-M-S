<?php

namespace App\Models;

use App\Enums\WorkOrderEventType;
use App\Enums\WorkOrderStatus;
use App\Tenancy\BelongsToTenant;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line of a work order's history.
 *
 * @property int $id
 * @property int $tenant_id
 * @property int $work_order_id
 * @property int $user_id
 * @property WorkOrderEventType $type
 * @property WorkOrderStatus|null $from_status
 * @property WorkOrderStatus|null $to_status
 * @property int|null $previous_technician_id
 * @property int|null $technician_id
 * @property string|null $reason
 * @property array<string, array{old: string|null, new: string|null}>|null $edits
 * @property CarbonImmutable $created_at
 */
class WorkOrderEvent extends Model
{
    use BelongsToTenant;

    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => WorkOrderEventType::class,
            'from_status' => WorkOrderStatus::class,
            'to_status' => WorkOrderStatus::class,
            'edits' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function previousTechnician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'previous_technician_id');
    }
}
