<?php

namespace App\Models;

use App\Tenancy\BelongsToTenant;
use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One Follow-up and their technicians.
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property int $follow_up_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'follow_up_id'])]
class Team extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<TeamFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function followUp(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follow_up_id');
    }

    /**
     * @return HasMany<User, $this>
     */
    public function technicians(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<WorkOrder, $this>
     */
    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }
}
