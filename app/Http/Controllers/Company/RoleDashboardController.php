<?php

namespace App\Http\Controllers\Company;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Controller;
use App\Models\JobType;
use App\Models\Team;
use App\Models\User;
use App\Models\WorkOrder;
use App\WorkOrders\WorkOrderList;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The first page of each role: what needs that person today.
 */
class RoleDashboardController extends Controller
{
    private const LIST_LENGTH = 5;

    public function companyAdmin(Request $request): Response
    {
        $user = $this->user($request);
        $staff = fn (CompanyRole $role): int => User::query()->inCurrentTenant()->withCompanyRole($role)->count();
        $counts = WorkOrderList::counts($user);

        return Inertia::render('dashboards/CompanyAdmin', [
            'counts' => $counts,
            // What a new company still has to add before its first work order.
            'setup' => [
                'jobTypes' => JobType::query()->count(),
                'followUps' => $staff(CompanyRole::FollowUp),
                'technicians' => $staff(CompanyRole::Technician),
                'teams' => Team::query()->count(),
                'workOrders' => array_sum($counts),
            ],
            'toReview' => $this->list($user, WorkOrderStatus::Submitted),
            'unassigned' => $this->list($user, WorkOrderStatus::New),
            // Nobody in the company can give its admin a new password.
            'suggestGoogle' => GoogleController::isAvailable() && $user->google_id === null,
        ]);
    }

    public function followUp(Request $request): Response
    {
        $user = $this->user($request);

        return Inertia::render('dashboards/FollowUp', [
            'team' => $user->ledTeam?->name,
            'canCreate' => $user->can('create', WorkOrder::class) && WorkOrderList::companyIsReady(),
            'counts' => WorkOrderList::counts($user),
            'toReview' => $this->list($user, WorkOrderStatus::Submitted),
            'unassigned' => $this->list($user, WorkOrderStatus::New),
        ]);
    }

    public function technician(Request $request): Response
    {
        $user = $this->user($request);

        return Inertia::render('dashboards/Technician', [
            'counts' => WorkOrderList::counts($user),
            'returned' => $this->list($user, WorkOrderStatus::Returned),
            'inProgress' => $this->list($user, WorkOrderStatus::InProgress),
            'assigned' => $this->list($user, WorkOrderStatus::Assigned),
        ]);
    }

    /**
     * The nearest date first, then those without a date.
     *
     * @return array<int, array<string, mixed>>
     */
    private function list(User $user, WorkOrderStatus $status): array
    {
        return WorkOrder::query()
            ->visibleTo($user)
            ->where('status', $status)
            ->with(WorkOrderList::RELATIONS)
            ->orderByRaw('scheduled_for asc nulls last')
            ->orderBy('id')
            ->limit(self::LIST_LENGTH)
            ->get()
            ->map(WorkOrderList::row(...))
            ->all();
    }

    private function user(Request $request): User
    {
        return $request->user('web') ?? abort(403);
    }
}
