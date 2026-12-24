<?php

namespace App\Models;

use App\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $work_order_round_id
 * @property string $path
 * @property string $mime_type
 * @property int $size
 */
class WorkOrderPhoto extends Model
{
    use BelongsToTenant;

    /**
     * @return BelongsTo<WorkOrderRound, $this>
     */
    public function round(): BelongsTo
    {
        return $this->belongsTo(WorkOrderRound::class, 'work_order_round_id');
    }
}
