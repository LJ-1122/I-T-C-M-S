<?php

namespace Tests\Feature\Company;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Models\JobType;
use App\Models\PlatformOwner;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

/**
 * The numbers on the dashboards: the user's own company, team or work only.
 */
class RoleDashboardTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();
        $this->setUpCompany();
        $this->workOrder();
        $this->workOrder(WorkOrderStatus::Submitted);
        $this->workOrder(WorkOrderStatus::Returned);
    }

    public function test_the_company_admin_sees_the_totals_and_what_waits(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard.company-admin'))->assertInertia(fn (Assert $page) => $page
            ->where('counts.new', 1)->where('counts.submitted', 1)->where('counts.returned', 1)->where('counts.approved', 0)
            ->where('setup', ['jobTypes' => 1, 'followUps' => 1, 'technicians' => 1, 'teams' => 1, 'workOrders' => 3])
            ->has('toReview', 1)->has('unassigned', 1));
    }

    public function test_a_new_company_sees_only_its_own_empty_start(): void
    {
        $this->actingAs($this->userInTenant())->get(route('dashboard.company-admin'))->assertInertia(fn (Assert $page) => $page
            ->where('setup', ['jobTypes' => 0, 'followUps' => 0, 'technicians' => 0, 'teams' => 0, 'workOrders' => 0])
            ->has('toReview', 0));
    }

    public function test_a_follow_up_sees_the_team_and_one_without_a_team_sees_nothing(): void
    {
        $this->actingAs($this->followUp)->get(route('dashboard.follow-up'))->assertInertia(fn (Assert $page) => $page
            ->where('team', $this->team->name)->where('counts.submitted', 1)->has('toReview', 1));

        $this->actingAs($this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant))->get(route('dashboard.follow-up'))
            ->assertInertia(fn (Assert $page) => $page->where('team', null)->where('counts.submitted', 0)->has('toReview', 0)->has('unassigned', 0));
    }

    public function test_a_follow_up_can_create_work_orders_only_after_the_company_has_a_job_type(): void
    {
        $followUp = $this->userInTenant(CompanyRole::FollowUp);
        $this->inCompany(fn () => Team::factory()->create(['follow_up_id' => $followUp->id]), $followUp->tenant);
        $canCreate = fn (): bool => $this->actingAs($followUp->fresh())->get(route('dashboard.follow-up'))->inertiaProps('canCreate');

        $this->assertFalse($canCreate());

        $this->inCompany(fn () => JobType::factory()->create(), $followUp->tenant);
        $this->assertTrue($canCreate());
    }

    public function test_a_technician_sees_only_their_own_work(): void
    {
        $this->actingAs($this->technician)->get(route('dashboard.technician'))->assertInertia(fn (Assert $page) => $page
            ->has('returned', 1)->has('assigned', 0)->where('counts.new', 0));
        $this->actingAs($this->technicianIn($this->team))->get(route('dashboard.technician'))
            ->assertInertia(fn (Assert $page) => $page->has('returned', 0)->where('counts.returned', 0));
    }

    public function test_the_platform_owner_sees_numbers_and_nothing_else_of_a_company(): void
    {
        $this->actingAs(PlatformOwner::factory()->withTwoFactor()->create(), 'platform')->get(route('platform.dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('companies.0.work_orders', 3)->where('companies.0.open_work_orders', 3)
                ->where('companies.0', fn ($company) => collect($company)->keys()->sort()->values()->all() === ['id', 'name', 'open_work_orders', 'registered_at', 'users', 'work_orders']));
    }
}
