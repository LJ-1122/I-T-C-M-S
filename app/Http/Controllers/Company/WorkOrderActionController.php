<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkOrder;
use App\Rules\TenantRule;
use App\WorkOrders\WorkOrderWorkflow;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

/**
 * The buttons on a work order. Each one asks the policy who may press it, and
 * sends the version of the work order that the user was looking at.
 */
class WorkOrderActionController extends Controller
{
    public function __construct(private readonly WorkOrderWorkflow $workflow) {}

    public function assign(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'manage', ['technician_id' => ['required', 'integer']],
            fn (int $version, User $user, array $input) => $this->workflow->assign($workOrder, $version, $user, (int) $input['technician_id']));
    }

    public function changeTeam(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'changeTeam', [
            'team_id' => ['required', 'integer', TenantRule::exists('teams')],
            'technician_id' => ['nullable', 'integer'],
        ], fn (int $version, User $user, array $input) => $this->workflow->changeTeam(
            $workOrder, $version, $user, (int) $input['team_id'], isset($input['technician_id']) ? (int) $input['technician_id'] : null,
        ));
    }

    public function start(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'perform', [],
            fn (int $version, User $user) => $this->workflow->start($workOrder, $version, $user));
    }

    public function submit(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'perform', ['notes' => ['required', 'string', 'max:5000']],
            fn (int $version, User $user, array $input) => $this->workflow->submit($workOrder, $version, $user, $input['notes']));
    }

    public function approve(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'manage', [],
            fn (int $version, User $user) => $this->workflow->approve($workOrder, $version, $user));
    }

    public function return(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'manage', ['reason' => ['required', 'string', 'max:2000']],
            fn (int $version, User $user, array $input) => $this->workflow->return($workOrder, $version, $user, $input['reason']));
    }

    public function cancel(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        return $this->act($request, $workOrder, 'manage', ['reason' => ['required', 'string', 'max:2000']],
            fn (int $version, User $user, array $input) => $this->workflow->cancel($workOrder, $version, $user, $input['reason']));
    }

    /**
     * @param  array<string, array<int, mixed>>  $rules
     * @param  Closure(int, User, array<string, mixed>): void  $action
     */
    private function act(Request $request, WorkOrder $workOrder, string $ability, array $rules, Closure $action): RedirectResponse
    {
        Gate::authorize($ability, $workOrder);

        $input = $request->validate([...$rules, 'version' => ['required', 'integer']]);
        $action((int) $input['version'], $request->user('web') ?? abort(403), $input);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('messages.work_order_updated', ['number' => $workOrder->number]),
        ]);

        return to_route('work-orders.show', $workOrder);
    }
}
