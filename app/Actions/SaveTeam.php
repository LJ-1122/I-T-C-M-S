<?php

namespace App\Actions;

use App\Enums\WorkOrderStatus;
use App\Models\Team;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Saves a team with its technicians. A technician who still has work cannot
 * leave the team, because the work order belongs to the team.
 */
class SaveTeam
{
    /**
     * @param  array<int, int>  $technicianIds
     */
    public function handle(Team $team, array $technicianIds): void
    {
        DB::transaction(function () use ($team, $technicianIds): void {
            $team->save();

            // Locked, so that nobody assigns work to them or moves them until this is saved. In one
            // order, so that two teams saved at once never wait for each other forever.
            $moving = User::query()
                ->inCurrentTenant()
                ->where(fn ($query) => $query
                    ->where(fn ($leaving) => $leaving->where('team_id', $team->id)->whereKeyNot($technicianIds))
                    ->orWhere(fn ($joining) => $joining
                        ->whereKey($technicianIds)
                        ->where(fn ($from) => $from->whereNull('team_id')->orWhere('team_id', '!=', $team->id))))
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $this->refuseIfTheyHaveWork($moving);

            // Only the people locked above. Somebody who stays is left alone, because another
            // Company Admin may be moving them to another team right now.
            [$leaving, $joining] = $moving->partition(fn (User $technician): bool => $technician->team_id === $team->id);

            User::query()->inCurrentTenant()->whereKey($leaving->pluck('id'))->update(['team_id' => null]);
            User::query()->inCurrentTenant()->whereKey($joining->pluck('id'))->update(['team_id' => $team->id]);
        });
    }

    /**
     * @param  Collection<int, User>  $technicians
     */
    private function refuseIfTheyHaveWork(Collection $technicians): void
    {
        $workOrders = WorkOrder::query()
            ->whereIn('technician_id', $technicians->pluck('id'))
            ->whereIn('status', [WorkOrderStatus::Assigned, WorkOrderStatus::InProgress, WorkOrderStatus::Returned, WorkOrderStatus::Submitted])
            ->orderBy('number')
            ->get(['number', 'status', 'technician_id']);

        if ($workOrders->isEmpty()) {
            return;
        }

        [$toReview, $toReassign] = $workOrders->partition(fn (WorkOrder $workOrder): bool => $workOrder->status === WorkOrderStatus::Submitted);
        $numbers = fn (Collection $list): string => $list->map(fn (WorkOrder $workOrder): string => '#'.$workOrder->number)->implode(', ');

        throw ValidationException::withMessages(['technician_ids' => implode(' ', array_filter([
            __('messages.technician_has_work', [
                'names' => $technicians->whereIn('id', $workOrders->pluck('technician_id'))->pluck('name')->implode(', '),
            ]),
            $toReassign->isEmpty() ? null : __('messages.reassign_first', ['numbers' => $numbers($toReassign)]),
            $toReview->isEmpty() ? null : __('messages.review_first', ['numbers' => $numbers($toReview)]),
        ]))]);
    }
}
