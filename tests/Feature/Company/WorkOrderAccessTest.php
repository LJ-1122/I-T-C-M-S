<?php

namespace Tests\Feature\Company;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Models\JobType;
use App\Models\Team;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route as RegisteredRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

/**
 * Who sees a work order, who creates one, and who may press each button.
 */
class WorkOrderAccessTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    private Team $otherTeam;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();
        $this->setUpCompany();
        $this->otherTeam = $this->inCompany(fn () => Team::factory()->create());
    }

    public function test_each_role_sees_only_its_own_work_orders(): void
    {
        $otherTechnician = $this->technicianIn($this->otherTeam);
        $mine = $this->workOrder(WorkOrderStatus::Assigned);
        $unassigned = $this->workOrder();
        $elsewhere = $this->workOrder(WorkOrderStatus::Assigned, $this->otherTeam, $otherTechnician);
        $sees = fn (User $user, WorkOrder ...$expected) => $this->actingAs($user->fresh())->get(route('work-orders.index'))
            ->assertInertia(fn (Assert $page) => $page->component('company/work-orders/Index')
                ->where('workOrders.data', fn ($rows) => collect($rows)->pluck('id')->sort()->values()->all() === collect($expected)->pluck('id')->sort()->values()->all())
                ->where('counts.assigned', collect($expected)->where('status', WorkOrderStatus::Assigned)->count()));

        $sees($this->admin, $mine, $unassigned, $elsewhere);
        $sees($this->followUp, $mine, $unassigned);
        $sees($this->technician, $mine);
        $sees($this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant));
        $sees($this->technicianIn(null));
        $sees($this->userInTenant());
    }

    public function test_a_work_order_out_of_sight_is_not_found(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::Assigned);
        $strangers = [
            'another company' => $this->userInTenant(),
            'follow-up of another team' => $this->otherTeam->followUp()->firstOrFail(),
            'follow-up without a team' => $this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant),
            'technician of the same team' => $this->technicianIn($this->team),
        ];

        foreach ($strangers as $who => $user) {
            $this->actingAs($user->fresh())->get(route('work-orders.show', $workOrder))->assertNotFound();
            $this->get(route('work-orders.edit', $workOrder))->assertNotFound();
            // Not the list of missing fields, which would tell that it exists.
            $this->assertSame(404, $this->put(route('work-orders.update', $workOrder), [])->status(), "{$who}: update");

            foreach (['assign', 'change-team', 'start', 'submit', 'approve', 'return', 'cancel'] as $action) {
                $this->assertSame(404, $this->press($user, $workOrder, $action)->status(), "{$who}: {$action}");
            }
        }

        $this->assertSame(WorkOrderStatus::Assigned, $this->inCompany(fn () => $workOrder->refresh()->status));
    }

    /**
     * @return array<string, array{string, string, array<int, string>}>
     */
    public static function forbiddenActions(): array
    {
        return [
            'an admin does not do field work' => ['admin', 'assigned', ['start', 'submit']],
            'a follow-up does not do field work' => ['followUp', 'in_progress', ['start', 'submit']],
            'a follow-up does not change the team' => ['followUp', 'new', ['change-team']],
            'a technician does not manage' => ['technician', 'submitted', ['assign', 'change-team', 'approve', 'return', 'cancel']],
        ];
    }

    /**
     * @param  array<int, string>  $actions
     */
    #[DataProvider('forbiddenActions')]
    public function test_a_visible_work_order_with_a_forbidden_action_gives_403(string $who, string $status, array $actions): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::from($status));

        foreach ($actions as $action) {
            $this->press($this->{$who}, $workOrder, $action)->assertForbidden();
        }

        $this->assertSame($status, $this->inCompany(fn () => $workOrder->refresh()->status->value));
    }

    public function test_a_technician_cannot_open_the_forms(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::Assigned);
        $this->actingAs($this->technician->fresh());

        $this->get(route('work-orders.create'))->assertForbidden();
        $this->post(route('work-orders.store'), $this->details())->assertForbidden();
        $this->get(route('work-orders.edit', $workOrder))->assertForbidden();
        $this->put(route('work-orders.update', $workOrder), [...$this->details(), 'version' => 1])->assertForbidden();
        $this->post(route('work-orders.store'), [])->assertForbidden();
        $this->put(route('work-orders.update', $workOrder), [])->assertForbidden();
    }

    public function test_a_company_admin_creates_for_any_team_and_numbers_count_per_company(): void
    {
        $this->workOrder();
        $this->actingAs($this->admin)->post(route('work-orders.store'), [...$this->details(), 'team_id' => $this->otherTeam->id])->assertSessionHasNoErrors();

        $created = $this->inCompany(fn () => WorkOrder::query()->latest('id')->firstOrFail());
        $this->assertSame([2, $this->otherTeam->id, WorkOrderStatus::New, null], [$created->number, $created->team_id, $created->status, $created->technician_id]);

        $other = $this->userInTenant();
        $jobType = $this->inCompany(fn () => JobType::factory()->create(), $other->tenant);
        $team = $this->inCompany(fn () => Team::factory()->create(), $other->tenant);
        $this->actingAs($other)->post(route('work-orders.store'), [...$this->details(), 'job_type_id' => $jobType->id, 'team_id' => $team->id])->assertSessionHasNoErrors();
        $this->assertSame(1, $this->inCompany(fn () => WorkOrder::query()->sole()->number, $other->tenant));
    }

    public function test_a_follow_up_creates_only_for_their_own_team(): void
    {
        $this->actingAs($this->followUp->fresh())
            ->post(route('work-orders.store'), [...$this->details(), 'team_id' => $this->otherTeam->id, 'technician_id' => $this->technician->id])
            ->assertSessionHasNoErrors();

        $created = $this->inCompany(fn () => WorkOrder::query()->sole());
        $this->assertSame([$this->team->id, WorkOrderStatus::Assigned, $this->technician->id], [$created->team_id, $created->status, $created->technician_id]);

        $this->actingAs($this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant))->get(route('work-orders.create'))->assertForbidden();
    }

    public function test_rows_of_another_company_are_refused_in_the_form(): void
    {
        $other = $this->userInTenant();
        $jobType = $this->inCompany(fn () => JobType::factory()->create(), $other->tenant);
        $team = $this->inCompany(fn () => Team::factory()->create(), $other->tenant);

        $this->actingAs($this->admin)
            ->post(route('work-orders.store'), [...$this->details(), 'job_type_id' => $jobType->id, 'team_id' => $team->id])
            ->assertSessionHasErrors(['job_type_id', 'team_id']);
        $this->assertSame(0, $this->inCompany(fn () => WorkOrder::query()->count()));
    }

    public function test_a_technician_of_another_team_or_company_is_refused(): void
    {
        $workOrder = $this->workOrder();
        $elsewhere = $this->technicianIn($this->otherTeam);
        $foreign = $this->userInTenant(CompanyRole::Technician);

        foreach ([$this->admin, $this->followUp] as $user) {
            foreach ([$elsewhere, $foreign, $this->technicianIn(null), $this->followUp] as $wrong) {
                $this->press($user, $workOrder, 'assign', ['technician_id' => $wrong->id])->assertSessionHasErrors('technician_id');
            }
        }

        $this->actingAs($this->admin)
            ->post(route('work-orders.store'), [...$this->details(), 'team_id' => $this->team->id, 'technician_id' => $elsewhere->id])
            ->assertSessionHasErrors('technician_id');
        $this->assertSame(1, $this->inCompany(fn () => WorkOrder::query()->count()));
        $this->assertSame(WorkOrderStatus::New, $this->inCompany(fn () => $workOrder->refresh()->status));
    }

    public function test_the_list_filters_and_searches_without_leaving_the_team(): void
    {
        $mine = $this->workOrder(WorkOrderStatus::Assigned);
        $this->workOrder();
        $this->workOrder(WorkOrderStatus::Assigned, $this->otherTeam, $this->technicianIn($this->otherTeam));
        $finds = fn (array $query, int $count) => $this->actingAs($this->followUp->fresh())
            ->get(route('work-orders.index', $query))->assertInertia(fn (Assert $page) => $page->has('workOrders.data', $count));

        $finds(['status' => 'assigned'], 1);
        $finds(['search' => 'ROUTER'], 2);
        $finds(['search' => "#{$mine->number}"], 1);
        $finds(['search' => 'nothing like this'], 0);
        $finds(['status' => 'not-a-status'], 2);
    }

    public function test_a_list_in_place_of_a_search_is_ignored(): void
    {
        $this->workOrder();

        $this->actingAs($this->followUp->fresh())
            ->get(route('work-orders.index', ['search' => ['router'], 'status' => ['approved']]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('workOrders.data', 1)->where('filters', ['status' => null, 'search' => '']));
    }

    /**
     * Every address of the app with an id in it, so that a new one is tested as well.
     */
    public function test_an_id_of_the_wrong_kind_is_not_found(): void
    {
        $routes = array_filter(
            Route::getRoutes()->getRoutes(),
            fn (RegisteredRoute $route): bool => $route->parameterNames() !== [] && str_starts_with($route->getActionName(), 'App\\'),
        );
        $this->assertNotEmpty($routes);

        foreach ([$this->admin, $this->followUp, $this->technician] as $user) {
            foreach ($routes as $route) {
                foreach (['abc', '1a', '-1', '99999999999999999999'] as $id) {
                    $method = $route->methods()[0];
                    $address = (string) preg_replace('/\{\w+\}/', $id, $route->uri());

                    $this->assertSame(404, $this->actingAs($user)->call($method, $address)->status(), "{$method} {$address}");
                }
            }
        }
    }

    public function test_the_page_gives_the_history_only_to_those_who_manage(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::Returned);

        $this->actingAs($this->followUp->fresh())->get(route('work-orders.show', $workOrder))
            ->assertInertia(fn (Assert $page) => $page->component('company/work-orders/Show')->has('events', 5)->where('can.assign', true)->where('can.changeTeam', false)->where('can.submit', false));
        $this->actingAs($this->technician->fresh())->get(route('work-orders.show', $workOrder))
            ->assertInertia(fn (Assert $page) => $page->has('events', 0)->has('teams', 0)->where('returnReason', 'The photo is dark')->where('can.submit', true)->where('can.assign', false));
    }

    public function test_a_technician_does_not_see_the_unfinished_round_of_the_one_before(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::InProgress);
        $this->photoFor($workOrder);
        $new = $this->technicianIn($this->team);
        $this->press($this->admin, $workOrder, 'assign', ['technician_id' => $new->id]);

        $this->actingAs($new->fresh())->get(route('work-orders.show', $workOrder))->assertInertia(fn (Assert $page) => $page->has('rounds', 0));
        $this->actingAs($this->followUp->fresh())->get(route('work-orders.show', $workOrder))
            ->assertInertia(fn (Assert $page) => $page->has('rounds', 1)->where('rounds.0.state', 'abandoned')->has('rounds.0.photos', 1));
    }

    public function test_an_abandoned_round_does_not_count_as_a_submission(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::Returned);
        $second = $this->technicianIn($this->team);
        $this->press($this->admin, $workOrder, 'assign', ['technician_id' => $second->id]);
        $this->photoFor($workOrder);
        $this->press($second, $workOrder, 'submit', ['notes' => 'Label added'])->assertSessionHasNoErrors();

        $numbers = fn (User $user) => $this->actingAs($user->fresh())->get(route('work-orders.show', $workOrder))
            ->viewData('page')['props']['rounds'];

        $this->assertSame([1, null, 2], array_column($numbers($this->followUp), 'number'));
        $this->assertSame([1, 2], array_column($numbers($second), 'number'));
    }

    public function test_the_form_waits_for_a_job_type_and_a_team(): void
    {
        $admin = $this->userInTenant();
        $list = fn (bool $canCreate) => $this->actingAs($admin->fresh())->get(route('work-orders.index'))
            ->assertInertia(fn (Assert $page) => $page->where('canCreate', $canCreate)->where('needsSetup', ! $canCreate));

        $list(false);
        $this->get(route('work-orders.create'))->assertRedirect(route('work-orders.index'));

        $this->inCompany(fn () => JobType::factory()->create(), $admin->tenant);
        $list(false);

        $this->inCompany(fn () => Team::factory()->create(), $admin->tenant);
        $list(true);
        $this->get(route('work-orders.create'))->assertOk();

        $this->actingAs($this->technician->fresh())->get(route('work-orders.index'))
            ->assertInertia(fn (Assert $page) => $page->where('canCreate', false)->where('needsSetup', false));
    }

    public function test_a_work_order_cannot_move_to_a_team_of_another_company(): void
    {
        $workOrder = $this->workOrder();
        $other = $this->userInTenant();
        $foreign = $this->inCompany(fn () => Team::factory()->create(), $other->tenant);

        $this->press($this->admin, $workOrder, 'change-team', ['team_id' => $foreign->id])->assertSessionHasErrors('team_id');

        $this->assertSame($this->team->id, $this->inCompany(fn () => $workOrder->refresh()->team_id));
    }

    /**
     * @return array<string, mixed>
     */
    private function details(): array
    {
        return ['title' => 'New line', 'job_type_id' => $this->jobType->id, 'address' => 'Irbid'];
    }
}
