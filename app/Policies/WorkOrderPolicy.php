<?php

namespace App\Policies;

use App\Enums\CompanyRole;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderRound;
use Illuminate\Auth\Access\Response;

/**
 * A user who may not see a work order gets 404, and one who sees it but may
 * not act on it gets 403.
 */
class WorkOrderPolicy
{
    public function view(User $user, WorkOrder $workOrder): Response
    {
        return $workOrder->isVisibleTo($user) ? Response::allow() : Response::denyAsNotFound();
    }

    /**
     * Work that a technician left unfinished is for the office only: the next
     * technician does not even learn that it exists.
     */
    public function viewRound(User $user, WorkOrder $workOrder, WorkOrderRound $round): Response
    {
        return $round->abandoned_at === null || $this->manage($user, $workOrder)->allowed()
            ? $this->view($user, $workOrder)
            : Response::denyAsNotFound();
    }

    /**
     * A Follow-up creates for their own team, so they need one.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(CompanyRole::CompanyAdmin)
            || ($user->hasRole(CompanyRole::FollowUp) && $user->ledTeam !== null);
    }

    /**
     * Edit, assign, review and cancel.
     */
    public function manage(User $user, WorkOrder $workOrder): Response
    {
        return $this->visibleAnd($user, $workOrder, CompanyRole::CompanyAdmin, CompanyRole::FollowUp);
    }

    public function changeTeam(User $user, WorkOrder $workOrder): Response
    {
        return $this->visibleAnd($user, $workOrder, CompanyRole::CompanyAdmin);
    }

    /**
     * Start, add photos and submit: only the assigned technician sees the
     * work order as a technician.
     */
    public function perform(User $user, WorkOrder $workOrder): Response
    {
        return $this->visibleAnd($user, $workOrder, CompanyRole::Technician);
    }

    private function visibleAnd(User $user, WorkOrder $workOrder, CompanyRole ...$roles): Response
    {
        return match (true) {
            ! $workOrder->isVisibleTo($user) => Response::denyAsNotFound(),
            in_array($user->companyRole(), $roles, true) => Response::allow(),
            default => Response::deny(__('auth.forbidden')),
        };
    }
}
