<?php

namespace App\WorkOrders;

use App\Enums\WorkOrderStatus;
use App\Models\JobType;
use App\Models\Team;
use App\Models\User;
use App\Models\WorkOrder;

/**
 * What the lists and the dashboards show about work orders.
 */
class WorkOrderList
{
    /**
     * Load these before calling row().
     */
    public const RELATIONS = ['jobType:id,name', 'team:id,name', 'technician:id,name'];

    /**
     * Every work order needs a job type and a team, so a new company adds them first.
     */
    public static function companyIsReady(): bool
    {
        return JobType::query()->exists() && Team::query()->exists();
    }

    /**
     * @return array<string, mixed>
     */
    public static function row(WorkOrder $workOrder): array
    {
        return [
            'id' => $workOrder->id,
            'number' => $workOrder->number,
            'title' => $workOrder->title,
            'status' => $workOrder->status->value,
            'job_type' => $workOrder->jobType?->name,
            'team' => $workOrder->team?->name,
            'technician' => $workOrder->technician?->name,
            'address' => $workOrder->address,
            'scheduled_for' => $workOrder->scheduled_for?->format('Y-m-d'),
            'is_late' => self::isLate($workOrder),
        ];
    }

    /**
     * How many work orders the user can see in each status, with zeros.
     *
     * @return array<string, int>
     */
    public static function counts(User $user): array
    {
        $counts = WorkOrder::query()
            ->visibleTo($user)
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return array_reduce(
            WorkOrderStatus::cases(),
            fn (array $all, WorkOrderStatus $status): array => [...$all, $status->value => (int) ($counts[$status->value] ?? 0)],
            [],
        );
    }

    /**
     * Its day has passed in Amman, and the technician has not submitted it.
     */
    private static function isLate(WorkOrder $workOrder): bool
    {
        return $workOrder->scheduled_for !== null
            && ($workOrder->status->isAssignable())
            && $workOrder->scheduled_for->format('Y-m-d') < now('Asia/Amman')->format('Y-m-d');
    }
}
