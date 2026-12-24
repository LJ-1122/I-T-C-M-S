<?php

namespace App\WorkOrders;

use App\Enums\WorkOrderStatus;
use App\Models\Team;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderEvent;
use App\Models\WorkOrderPhoto;

/**
 * The page of one work order: its details, the submissions, the history, and
 * the actions that this user can take now.
 */
class WorkOrderPage
{
    /**
     * @return array<string, mixed>
     */
    public function props(WorkOrder $workOrder, User $user): array
    {
        $workOrder->load([...WorkOrderList::RELATIONS, 'rounds.photos', 'rounds.technician:id,name']);

        $status = $workOrder->status;
        $manages = $user->can('manage', $workOrder);
        $performs = $user->can('perform', $workOrder);
        $can = [
            'edit' => $manages && $status->isEditable(),
            'assign' => $manages && $status->isAssignable(),
            'changeTeam' => $status->isEditable() && $user->can('changeTeam', $workOrder),
            'review' => $manages && $status === WorkOrderStatus::Submitted,
            'cancel' => $manages && $status->isAssignable(),
            'start' => $performs && $status === WorkOrderStatus::Assigned,
            'submit' => $performs && $status->isInTheField(),
        ];

        return [
            'workOrder' => [
                ...WorkOrderList::row($workOrder),
                'version' => $workOrder->version,
                'description' => $workOrder->description,
                'customer_name' => $workOrder->customer_name,
                'customer_phone' => $workOrder->customer_phone,
                'team_id' => $workOrder->team_id,
                'technician_id' => $workOrder->technician_id,
                'created_at' => $workOrder->created_at->toIso8601String(),
            ],
            'can' => $can,
            // The technician sees why the work came back, but not the whole history.
            'returnReason' => $status === WorkOrderStatus::Returned
                ? $workOrder->events()->reorder('id', 'desc')->where('type', 'returned')->value('reason')
                : null,
            'rounds' => $this->rounds($workOrder, $manages),
            'events' => $manages ? $this->events($workOrder) : [],
            'teams' => $can['assign'] ? $this->teams($workOrder, $can['changeTeam']) : [],
        ];
    }

    /**
     * An abandoned round is not a submission: it has no number, and only the
     * office sees it.
     *
     * @return list<array<string, mixed>>
     */
    private function rounds(WorkOrder $workOrder, bool $manages): array
    {
        $rounds = [];
        $submissions = 0;

        foreach ($workOrder->rounds as $round) {
            $isAbandoned = $round->abandoned_at !== null;

            if ($isAbandoned && ! $manages) {
                continue;
            }

            $rounds[] = [
                'id' => $round->id,
                'number' => $isAbandoned ? null : ++$submissions,
                'technician' => $round->technician?->name,
                'notes' => $round->notes,
                'state' => match (true) {
                    $round->submitted_at !== null => 'submitted',
                    $isAbandoned => 'abandoned',
                    default => 'open',
                },
                'submitted_at' => $round->submitted_at?->toIso8601String(),
                'photos' => $round->photos->map(fn (WorkOrderPhoto $photo): int => $photo->id),
            ];
        }

        return $rounds;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function events(WorkOrder $workOrder): array
    {
        return $workOrder->events()
            ->with(['user:id,name', 'technician:id,name', 'previousTechnician:id,name'])
            ->reorder('id', 'desc')
            ->get()
            ->map(fn (WorkOrderEvent $event): array => [
                'id' => $event->id,
                'type' => $event->type->value,
                'user' => $event->user?->name,
                'from_status' => $event->from_status?->value,
                'to_status' => $event->to_status?->value,
                'technician' => $event->technician?->name,
                'previous_technician' => $event->previousTechnician?->name,
                'reason' => $event->reason,
                'edits' => $event->edits,
                'created_at' => $event->created_at->toIso8601String(),
            ])
            ->all();
    }

    /**
     * The technicians to choose from: of this team, or of every team when the
     * user can move the work order to another one.
     *
     * @return array<int, array<string, mixed>>
     */
    private function teams(WorkOrder $workOrder, bool $everyTeam): array
    {
        return Team::query()
            ->when(! $everyTeam, fn ($query) => $query->whereKey($workOrder->team_id))
            ->with('technicians:id,name,team_id')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Team $team): array => [
                'id' => $team->id,
                'name' => $team->name,
                'technicians' => $team->technicians->map->only(['id', 'name'])->values(),
            ])
            ->all();
    }
}
