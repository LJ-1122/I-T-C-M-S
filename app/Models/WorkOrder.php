<?php

namespace App\Models;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Tenancy\BelongsToTenant;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * The status, the technician and the team are not fillable: only
 * WorkOrderWorkflow changes them.
 *
 * @property int $id
 * @property int $tenant_id
 * @property int $number
 * @property string $title
 * @property string|null $description
 * @property int $job_type_id
 * @property int $team_id
 * @property int|null $technician_id
 * @property string|null $customer_name
 * @property string|null $customer_phone
 * @property string $address
 * @property CarbonImmutable|null $scheduled_for
 * @property WorkOrderStatus $status
 * @property int $version
 * @property int $created_by
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable(['title', 'description', 'job_type_id', 'customer_name', 'customer_phone', 'address', 'scheduled_for'])]
class WorkOrder extends Model
{
    use BelongsToTenant;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => WorkOrderStatus::class,
            'scheduled_for' => 'immutable_date:Y-m-d',
        ];
    }

    /**
     * @return BelongsTo<JobType, $this>
     */
    public function jobType(): BelongsTo
    {
        return $this->belongsTo(JobType::class);
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * @return HasMany<WorkOrderRound, $this>
     */
    public function rounds(): HasMany
    {
        return $this->hasMany(WorkOrderRound::class)->orderBy('number');
    }

    /**
     * The round that the technician is working on, if there is one.
     *
     * @return HasOne<WorkOrderRound, $this>
     */
    public function openRound(): HasOne
    {
        return $this->hasOne(WorkOrderRound::class)->whereNull(['submitted_at', 'abandoned_at']);
    }

    /**
     * @return HasMany<WorkOrderEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(WorkOrderEvent::class)->orderBy('id');
    }

    /**
     * A Company Admin sees every work order of the company, a Follow-up those
     * of their team, and a technician those assigned to them.
     */
    public function isVisibleTo(User $user): bool
    {
        return $user->tenant_id === $this->tenant_id && match ($user->companyRole()) {
            CompanyRole::CompanyAdmin => true,
            CompanyRole::FollowUp => $user->ledTeam?->id === $this->team_id,
            CompanyRole::Technician => $user->id === $this->technician_id,
            null => false,
        };
    }

    /**
     * The same rule as isVisibleTo(), for lists.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        match ($user->companyRole()) {
            CompanyRole::CompanyAdmin => null,
            CompanyRole::FollowUp => $query->where('team_id', $user->ledTeam?->id),
            CompanyRole::Technician => $query->where('technician_id', $user->id),
            null => $query->whereRaw('false'),
        };
    }
}
