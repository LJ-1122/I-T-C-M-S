<?php

namespace App\Http\Controllers\Company;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Company\SaveWorkOrderRequest;
use App\Models\JobType;
use App\Models\Team;
use App\Models\User;
use App\Models\WorkOrder;
use App\WorkOrders\WorkOrderList;
use App\WorkOrders\WorkOrderPage;
use App\WorkOrders\WorkOrderWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class WorkOrderController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $this->user($request);
        $status = WorkOrderStatus::tryFrom((string) $request->string('status', strict: true));
        $search = trim((string) $request->string('search', strict: true));
        $mayCreate = $user->can('create', WorkOrder::class);
        $isReady = WorkOrderList::companyIsReady();

        return Inertia::render('company/work-orders/Index', [
            'workOrders' => WorkOrder::query()
                ->visibleTo($user)
                ->with(WorkOrderList::RELATIONS)
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($search !== '', fn ($query) => $query->where(fn ($match) => $match
                    ->whereLike('title', "%{$search}%")
                    ->orWhereLike('customer_name', "%{$search}%")
                    ->orWhereLike('customer_phone', "%{$search}%")
                    ->orWhereLike('address', "%{$search}%")
                    ->when(ctype_digit(ltrim($search, '#')) && strlen($search) < 10, fn ($number) => $number->orWhere('number', (int) ltrim($search, '#')))))
                ->latest('id')
                ->paginate(20)
                ->withQueryString()
                ->through(WorkOrderList::row(...)),
            'counts' => WorkOrderList::counts($user),
            'filters' => ['status' => $status?->value, 'search' => $search],
            'canCreate' => $mayCreate && $isReady,
            'needsSetup' => $mayCreate && ! $isReady,
        ]);
    }

    public function create(Request $request): Response|RedirectResponse
    {
        Gate::authorize('create', WorkOrder::class);

        // Without them the form cannot be completed, and the list says what is missing.
        return WorkOrderList::companyIsReady() ? $this->form($this->user($request)) : to_route('work-orders.index');
    }

    public function store(SaveWorkOrderRequest $request, WorkOrderWorkflow $workflow): RedirectResponse
    {
        $user = $this->user($request);
        $workOrder = $workflow->create(
            $user,
            $user->hasRole(CompanyRole::CompanyAdmin) ? $request->integer('team_id') : (int) $user->ledTeam?->id,
            $request->details(),
            $request->filled('technician_id') ? $request->integer('technician_id') : null,
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.work_order_created', ['number' => $workOrder->number])]);

        return to_route('work-orders.show', $workOrder);
    }

    public function show(Request $request, WorkOrder $workOrder, WorkOrderPage $page): Response
    {
        Gate::authorize('view', $workOrder);

        return Inertia::render('company/work-orders/Show', $page->props($workOrder, $this->user($request)));
    }

    public function edit(Request $request, WorkOrder $workOrder): Response|RedirectResponse
    {
        Gate::authorize('manage', $workOrder);

        return $workOrder->status->isEditable()
            ? $this->form($this->user($request), $workOrder)
            : to_route('work-orders.show', $workOrder);
    }

    public function update(SaveWorkOrderRequest $request, WorkOrder $workOrder, WorkOrderWorkflow $workflow): RedirectResponse
    {
        $workflow->edit($workOrder, $request->integer('version'), $this->user($request), $request->details());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.work_order_updated', ['number' => $workOrder->number])]);

        return to_route('work-orders.show', $workOrder);
    }

    private function form(User $user, ?WorkOrder $workOrder = null): Response
    {
        $isAdmin = $user->hasRole(CompanyRole::CompanyAdmin);

        return Inertia::render('company/work-orders/Form', [
            'workOrder' => $workOrder?->only(['id', 'number', 'version', 'title', 'description', 'job_type_id', 'customer_name', 'customer_phone', 'address']),
            'scheduledFor' => $workOrder?->scheduled_for?->format('Y-m-d'),
            'jobTypes' => JobType::query()->orderBy('name')->get(['id', 'name']),
            // The team and the technician are chosen here only for a new work order.
            'teams' => $workOrder !== null ? [] : Team::query()
                ->when(! $isAdmin, fn ($query) => $query->whereKey($user->ledTeam?->id))
                ->with('technicians:id,name,team_id')
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Team $team): array => [
                    'id' => $team->id,
                    'name' => $team->name,
                    'technicians' => $team->technicians->map->only(['id', 'name'])->values(),
                ]),
        ]);
    }

    private function user(Request $request): User
    {
        return $request->user('web') ?? abort(403);
    }
}
