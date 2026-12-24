<?php

namespace App\WorkOrders;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderEventType;
use App\Enums\WorkOrderStatus;
use App\Models\JobType;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderEvent;
use App\Models\WorkOrderRound;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Every change to a work order goes through here. Each one locks the row,
 * checks the current status, and adds a line to the history.
 *
 * WorkOrderPolicy decides who may do it. This class decides whether the work
 * order is in a state that allows it.
 */
class WorkOrderWorkflow
{
    /**
     * @param  array<string, mixed>  $details
     */
    public function create(User $actor, int $teamId, array $details, ?int $technicianId = null): WorkOrder
    {
        return DB::transaction(function () use ($actor, $teamId, $details, $technicianId): WorkOrder {
            // One at a time in a company, so that no number is used twice. This lock does not
            // stop other rows from pointing to the company, which could end in a deadlock.
            Tenant::query()->whereKey($actor->tenant_id)->lockForNoKeyUpdate()->firstOrFail();

            $workOrder = new WorkOrder($details);
            $workOrder->forceFill([
                'number' => 1 + (int) WorkOrder::query()->max('number'),
                'team_id' => $teamId,
                'status' => WorkOrderStatus::New,
                'version' => 1,
                'created_by' => $actor->id,
            ])->save();

            $this->record($workOrder, $actor, WorkOrderEventType::Created, null, WorkOrderStatus::New);

            if ($technicianId !== null) {
                $this->placeTechnician($workOrder, $actor, $technicianId);
            }

            return $workOrder;
        });
    }

    /**
     * @param  array<string, mixed>  $details
     */
    public function edit(WorkOrder $workOrder, int $version, User $actor, array $details): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status->isEditable(), function (WorkOrder $workOrder) use ($actor, $details): void {
            $before = $workOrder->getOriginal();
            $workOrder->fill($details);
            $changes = [];

            foreach (array_keys($workOrder->getDirty()) as $field) {
                $changes[$field] = [
                    'old' => $this->readable($field, $before[$field] ?? null),
                    'new' => $this->readable($field, $workOrder->getAttribute($field)),
                ];
            }

            if ($changes !== []) {
                $this->record($workOrder, $actor, WorkOrderEventType::Edited, edits: $changes);
            }
        });
    }

    /**
     * Assign a technician, or replace the current one.
     */
    public function assign(WorkOrder $workOrder, int $version, User $actor, int $technicianId): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status->isAssignable(), function (WorkOrder $workOrder) use ($actor, $technicianId): void {
            $this->placeTechnician($workOrder, $actor, $technicianId);
        });
    }

    /**
     * Move the work order to another team. When it already has a technician,
     * one of the new team takes over in the same step.
     */
    public function changeTeam(WorkOrder $workOrder, int $version, User $actor, int $teamId, ?int $technicianId): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status->isEditable(), function (WorkOrder $workOrder) use ($actor, $teamId, $technicianId): void {
            if ($teamId === $workOrder->team_id) {
                throw ValidationException::withMessages(['team_id' => __('messages.same_team')]);
            }

            $changes = ['team_id' => ['old' => $this->readable('team_id', $workOrder->team_id), 'new' => $this->readable('team_id', $teamId)]];
            $previous = $workOrder->technician_id;
            $workOrder->forceFill(['team_id' => $teamId]);

            if ($workOrder->status === WorkOrderStatus::Assigned) {
                $workOrder->forceFill(['technician_id' => $this->technicianOfTheTeam($workOrder, $technicianId)->id]);
            }

            $this->record($workOrder, $actor, WorkOrderEventType::TeamChanged, $workOrder->status, $workOrder->status, [
                'previous_technician_id' => $previous,
                'technician_id' => $workOrder->technician_id,
            ], $changes);
        });
    }

    public function start(WorkOrder $workOrder, int $version, User $technician): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status === WorkOrderStatus::Assigned, function (WorkOrder $workOrder) use ($technician): void {
            $this->moveTo($workOrder, $technician, WorkOrderStatus::InProgress, WorkOrderEventType::Started);
            $this->openRound($workOrder);
        });
    }

    public function submit(WorkOrder $workOrder, int $version, User $technician, string $notes): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status->isInTheField(), function (WorkOrder $workOrder) use ($technician, $notes): void {
            $round = $workOrder->openRound()->firstOrFail();

            if ($round->photos()->doesntExist()) {
                throw ValidationException::withMessages(['photo' => __('messages.photo_needed')]);
            }

            $round->forceFill(['notes' => $notes, 'submitted_at' => now()])->save();
            $this->moveTo($workOrder, $technician, WorkOrderStatus::Submitted, WorkOrderEventType::Submitted);
        });
    }

    public function approve(WorkOrder $workOrder, int $version, User $actor): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status === WorkOrderStatus::Submitted, function (WorkOrder $workOrder) use ($actor): void {
            $this->moveTo($workOrder, $actor, WorkOrderStatus::Approved, WorkOrderEventType::Approved);
        });
    }

    /**
     * Send the work back to the technician, who gets a new round.
     */
    public function return(WorkOrder $workOrder, int $version, User $actor, string $reason): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status === WorkOrderStatus::Submitted, function (WorkOrder $workOrder) use ($actor, $reason): void {
            $this->moveTo($workOrder, $actor, WorkOrderStatus::Returned, WorkOrderEventType::Returned, $reason);
            $this->openRound($workOrder);
        });
    }

    public function cancel(WorkOrder $workOrder, int $version, User $actor, string $reason): void
    {
        $this->change($workOrder, $version, fn (WorkOrderStatus $status): bool => $status->isAssignable(), function (WorkOrder $workOrder) use ($actor, $reason): void {
            $this->abandonOpenRound($workOrder);
            $this->moveTo($workOrder, $actor, WorkOrderStatus::Cancelled, WorkOrderEventType::Cancelled, $reason);
        });
    }

    /**
     * Run the callback on the locked row while the technician still works on
     * it. For photos, which do not change the work order itself.
     *
     * @template TResult
     *
     * @param  Closure(WorkOrderRound): TResult  $callback
     * @return TResult
     */
    public function onOpenRound(WorkOrder $workOrder, User $technician, Closure $callback): mixed
    {
        return DB::transaction(function () use ($workOrder, $technician, $callback): mixed {
            $locked = WorkOrder::query()->lockForUpdate()->findOrFail($workOrder->id);
            $round = $locked->openRound()->first();

            if (! $locked->status->isInTheField() || $locked->technician_id !== $technician->id || $round === null) {
                throw $this->changedMeanwhile($workOrder);
            }

            return $callback($round);
        });
    }

    /**
     * Lock the row, refuse a work order that somebody else changed since the
     * page was opened, or that is in the wrong status, then save the change.
     *
     * @param  Closure(WorkOrderStatus): bool  $allowed
     * @param  Closure(WorkOrder): void  $change
     */
    private function change(WorkOrder $workOrder, int $version, Closure $allowed, Closure $change): void
    {
        DB::transaction(function () use ($workOrder, $version, $allowed, $change): void {
            $locked = WorkOrder::query()->lockForUpdate()->findOrFail($workOrder->id);

            if ($locked->version !== $version || ! $allowed($locked->status)) {
                throw $this->changedMeanwhile($workOrder);
            }

            $change($locked);
            $locked->forceFill(['version' => $locked->version + 1])->save();
        });
    }

    /**
     * Always answered with the page of the work order, which shows its current
     * state. An open form would keep sending the old version.
     */
    private function changedMeanwhile(WorkOrder $workOrder): ValidationException
    {
        return ValidationException::withMessages(['work_order' => __('messages.work_order_changed')])
            ->redirectTo(route('work-orders.show', $workOrder));
    }

    private function moveTo(WorkOrder $workOrder, User $actor, WorkOrderStatus $to, WorkOrderEventType $type, ?string $reason = null): void
    {
        $this->record($workOrder, $actor, $type, $workOrder->status, $to, ['reason' => $reason]);
        $workOrder->forceFill(['status' => $to]);
    }

    private function placeTechnician(WorkOrder $workOrder, User $actor, int $technicianId): void
    {
        $technician = $this->technicianOfTheTeam($workOrder, $technicianId);
        $previous = $workOrder->technician_id;
        $from = $workOrder->status;

        if ($previous === $technician->id) {
            throw ValidationException::withMessages(['technician_id' => __('messages.same_technician')]);
        }

        // Returned work stays returned: the new technician starts a fresh round at once.
        $to = $from === WorkOrderStatus::Returned ? WorkOrderStatus::Returned : WorkOrderStatus::Assigned;

        $this->abandonOpenRound($workOrder);
        $workOrder->forceFill(['technician_id' => $technician->id, 'status' => $to])->save();

        if ($to === WorkOrderStatus::Returned) {
            $this->openRound($workOrder);
        }

        $this->record(
            $workOrder,
            $actor,
            $previous === null ? WorkOrderEventType::Assigned : WorkOrderEventType::Reassigned,
            $from,
            $to,
            ['previous_technician_id' => $previous, 'technician_id' => $technician->id],
        );
    }

    /**
     * The row is locked, so the technician cannot leave the team meanwhile.
     */
    private function technicianOfTheTeam(WorkOrder $workOrder, ?int $technicianId): User
    {
        $technician = User::query()
            ->inCurrentTenant()
            ->withCompanyRole(CompanyRole::Technician)
            ->where('team_id', $workOrder->team_id)
            ->lockForUpdate()
            ->find($technicianId);

        return $technician ?? throw ValidationException::withMessages(['technician_id' => __('messages.technician_not_in_team')]);
    }

    private function openRound(WorkOrder $workOrder): void
    {
        (new WorkOrderRound)->forceFill([
            'work_order_id' => $workOrder->id,
            'number' => 1 + (int) $workOrder->rounds()->max('number'),
            'technician_id' => $workOrder->technician_id,
        ])->save();
    }

    /**
     * Its photos stay in the history, but it never counts as a submission.
     */
    private function abandonOpenRound(WorkOrder $workOrder): void
    {
        $workOrder->openRound()->first()?->forceFill(['abandoned_at' => now()])->save();
    }

    /**
     * @param  array{reason?: string|null, technician_id?: int|null, previous_technician_id?: int|null}  $extra
     * @param  array<string, array{old: string|null, new: string|null}>|null  $edits
     */
    private function record(WorkOrder $workOrder, User $actor, WorkOrderEventType $type, ?WorkOrderStatus $from = null, ?WorkOrderStatus $to = null, array $extra = [], ?array $edits = null): void
    {
        (new WorkOrderEvent)->forceFill([
            'work_order_id' => $workOrder->id,
            'user_id' => $actor->id,
            'type' => $type,
            'from_status' => $from,
            'to_status' => $to,
            'edits' => $edits,
            ...$extra,
        ])->save();
    }

    /**
     * Names instead of ids, so the history still reads well after a rename.
     */
    private function readable(string $field, mixed $value): ?string
    {
        return match (true) {
            $value === null => null,
            $field === 'job_type_id' => JobType::query()->whereKey($value)->value('name'),
            $field === 'team_id' => Team::query()->whereKey($value)->value('name'),
            $value instanceof \DateTimeInterface => $value->format('Y-m-d'),
            default => (string) $value,
        };
    }
}
