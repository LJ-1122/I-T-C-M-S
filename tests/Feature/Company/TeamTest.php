<?php

namespace Tests\Feature\Company;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

class TeamTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();
        $this->setUpCompany();
    }

    public function test_a_company_admin_creates_a_team_with_technicians(): void
    {
        $followUp = $this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant);
        $free = $this->technicianIn(null);

        $this->actingAs($this->admin)
            ->post(route('teams.store'), ['name' => 'North', 'follow_up_id' => $followUp->id, 'technician_ids' => [$free->id]])
            ->assertRedirect(route('teams.index'))->assertSessionHasNoErrors();

        $team = $this->inCompany(fn () => Team::query()->where('name', 'North')->sole());
        $this->assertSame($this->admin->tenant_id, $team->tenant_id);
        $this->assertSame($followUp->id, $team->follow_up_id);
        $this->assertSame($team->id, $free->refresh()->team_id);

        $this->get(route('teams.index'))->assertInertia(fn (Assert $page) => $page
            ->component('company/Teams')->has('teams', 2)->has('followUps', 2)->has('technicians', 2));
    }

    public function test_a_follow_up_leads_at_most_one_team(): void
    {
        $this->save(['name' => 'North', 'follow_up_id' => $this->followUp->id])->assertSessionHasErrors('follow_up_id');
    }

    public function test_people_with_the_wrong_role_or_from_another_company_are_refused(): void
    {
        $foreignFollowUp = $this->userInTenant(CompanyRole::FollowUp);
        $foreignTechnician = $this->userInTenant(CompanyRole::Technician);
        $followUp = $this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant);

        $this->save(['name' => 'A', 'follow_up_id' => $foreignFollowUp->id])->assertSessionHasErrors('follow_up_id');
        $this->save(['name' => 'B', 'follow_up_id' => $this->technician->id])->assertSessionHasErrors('follow_up_id');
        $this->save(['name' => 'C', 'follow_up_id' => $followUp->id, 'technician_ids' => [$foreignTechnician->id]])->assertSessionHasErrors('technician_ids.0');

        $this->assertNull($foreignTechnician->refresh()->team_id);
        $this->assertSame(1, $this->inCompany(fn () => Team::query()->count()));
    }

    public function test_the_database_refuses_a_team_of_another_company(): void
    {
        $foreign = $this->userInTenant(CompanyRole::Technician);

        $this->expectException(QueryException::class);

        DB::table('users')->where('id', $foreign->id)->update(['team_id' => $this->team->id]);
    }

    public function test_a_technician_without_work_can_move_and_leave(): void
    {
        $other = $this->otherTeam();

        $this->save(['name' => $other->name, 'follow_up_id' => $other->follow_up_id, 'technician_ids' => [$this->technician->id]], $other)->assertSessionHasNoErrors();
        $this->assertSame($other->id, $this->technician->refresh()->team_id);

        $this->save(['name' => $other->name, 'follow_up_id' => $other->follow_up_id], $other)->assertSessionHasNoErrors();
        $this->assertNull($this->technician->refresh()->team_id);
    }

    #[TestWith([WorkOrderStatus::Assigned])]
    #[TestWith([WorkOrderStatus::InProgress])]
    #[TestWith([WorkOrderStatus::Returned])]
    #[TestWith([WorkOrderStatus::Submitted])]
    public function test_a_technician_with_work_cannot_move_or_leave(WorkOrderStatus $status): void
    {
        $workOrder = $this->workOrder($status);
        $other = $this->otherTeam();

        $this->save(['name' => $other->name, 'follow_up_id' => $other->follow_up_id, 'technician_ids' => [$this->technician->id]], $other)->assertSessionHasErrors('technician_ids');
        $this->save(['name' => $this->team->name, 'follow_up_id' => $this->followUp->id], $this->team)->assertSessionHasErrors('technician_ids');

        $this->assertStringContainsString("#{$workOrder->number}", session('errors')->first('technician_ids'));
        $this->assertSame($this->team->id, $this->technician->refresh()->team_id);
    }

    /**
     * Assigning work locks the technician too, so the two wait for each other.
     */
    public function test_a_technician_without_a_team_is_locked_while_they_join(): void
    {
        [$first, $second] = [$this->technicianIn(null), $this->technicianIn(null)];
        $isLocking = false;
        $locked = [];
        // Always in one order, or two teams saved at once could wait for each other forever.
        DB::listen(function (QueryExecuted $query) use (&$isLocking): void {
            $isLocking = str_ends_with($query->sql, 'order by "id" asc for update');
        });
        User::retrieved(function (User $user) use (&$isLocking, &$locked): void {
            if ($isLocking) {
                $locked[] = $user->id;
            }
        });

        $this->save(['name' => $this->team->name, 'follow_up_id' => $this->followUp->id, 'technician_ids' => [$second->id, $this->technician->id, $first->id]], $this->team)->assertSessionHasNoErrors();

        $this->assertSame([$first->id, $second->id], $locked);
        $this->assertSame(3, User::query()->where('team_id', $this->team->id)->count());
    }

    public function test_a_technician_who_is_moved_at_the_same_moment_is_not_brought_back(): void
    {
        $other = $this->otherTeam();
        $moved = false;
        DB::listen(function (QueryExecuted $query) use ($other, &$moved): void {
            // Another Company Admin saves the other team after this one has read who is moving.
            if (! $moved && str_ends_with($query->sql, 'for update')) {
                $moved = DB::table('users')->where('id', $this->technician->id)->update(['team_id' => $other->id]) === 1;
            }
        });

        $this->save(['name' => 'New name', 'follow_up_id' => $this->followUp->id, 'technician_ids' => [$this->technician->id]], $this->team)->assertSessionHasNoErrors();

        $this->assertTrue($moved);
        $this->assertSame($other->id, $this->technician->refresh()->team_id);
    }

    public function test_a_technician_who_joins_at_the_same_moment_is_not_removed(): void
    {
        $free = $this->technicianIn(null);
        $joined = false;
        DB::listen(function (QueryExecuted $query) use ($free, &$joined): void {
            // Another Company Admin adds them after this one has read who is moving.
            if (! $joined && str_ends_with($query->sql, 'for update')) {
                $joined = DB::table('users')->where('id', $free->id)->update(['team_id' => $this->team->id]) === 1;
            }
        });

        $this->save(['name' => $this->team->name, 'follow_up_id' => $this->followUp->id], $this->team)->assertSessionHasNoErrors();

        $this->assertTrue($joined);
        $this->assertSame($this->team->id, $free->refresh()->team_id);
        $this->assertNull($this->technician->refresh()->team_id);
    }

    public function test_the_refusal_lists_what_to_reassign_and_what_to_review(): void
    {
        $assigned = $this->workOrder(WorkOrderStatus::Assigned);
        $submitted = $this->workOrder(WorkOrderStatus::Submitted);

        $this->save(['name' => $this->team->name, 'follow_up_id' => $this->followUp->id], $this->team)->assertSessionHasErrors('technician_ids');

        $message = session('errors')->first('technician_ids');
        $this->assertStringContainsString(__('messages.reassign_first', ['numbers' => "#{$assigned->number}"]), $message);
        $this->assertStringContainsString(__('messages.review_first', ['numbers' => "#{$submitted->number}"]), $message);
    }

    #[TestWith([WorkOrderStatus::Approved])]
    #[TestWith([WorkOrderStatus::Cancelled])]
    public function test_finished_work_does_not_keep_a_technician(WorkOrderStatus $status): void
    {
        $this->workOrder($status);

        $this->save(['name' => $this->team->name, 'follow_up_id' => $this->followUp->id], $this->team)->assertSessionHasNoErrors();
        $this->assertNull($this->technician->refresh()->team_id);
    }

    public function test_a_new_follow_up_takes_over_the_open_work_orders(): void
    {
        $workOrder = $this->workOrder(WorkOrderStatus::Submitted);
        $new = $this->userInTenant(CompanyRole::FollowUp, $this->admin->tenant);

        $this->save(['name' => $this->team->name, 'follow_up_id' => $new->id, 'technician_ids' => [$this->technician->id]], $this->team)->assertSessionHasNoErrors();

        $this->actingAs($new)->get(route('work-orders.show', $workOrder))->assertOk();
        $this->actingAs($this->followUp->fresh())->get(route('work-orders.show', $workOrder))->assertNotFound();
    }

    public function test_only_an_empty_team_can_be_deleted(): void
    {
        $this->actingAs($this->admin)->delete(route('teams.destroy', $this->team))->assertSessionHasErrors('team');

        $empty = $this->otherTeam();
        $this->delete(route('teams.destroy', $empty))->assertSessionHasNoErrors();
        $this->assertModelMissing($empty);
    }

    public function test_a_team_that_gets_work_at_the_last_moment_is_kept(): void
    {
        $team = $this->otherTeam();
        Team::deleting(fn () => $this->workOrder(team: $team));

        $this->actingAs($this->admin)->delete(route('teams.destroy', $team))->assertSessionHasErrors(['team' => __('messages.team_in_use')]);

        $this->assertModelExists($team);
    }

    public function test_a_team_of_another_company_is_not_found(): void
    {
        $this->actingAs($this->userInTenant());

        $this->put(route('teams.update', $this->team), ['name' => 'X', 'follow_up_id' => 1])->assertNotFound();
        $this->delete(route('teams.destroy', $this->team))->assertNotFound();
    }

    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_other_roles_cannot_manage_teams(CompanyRole $role): void
    {
        $this->actingAs($this->userInTenant($role, $this->admin->tenant));

        $this->get(route('teams.index'))->assertForbidden();
        $this->post(route('teams.store'), ['name' => 'X'])->assertForbidden();
        $this->put(route('teams.update', $this->team), ['name' => 'X'])->assertForbidden();
        $this->delete(route('teams.destroy', $this->team))->assertForbidden();
    }

    private function otherTeam(): Team
    {
        return $this->inCompany(fn () => Team::factory()->create());
    }

    /**
     * @param  array<string, mixed>  $input
     */
    private function save(array $input, ?Team $team = null): TestResponse
    {
        $this->actingAs(User::query()->findOrFail($this->admin->id));

        return $team === null ? $this->post(route('teams.store'), $input) : $this->put(route('teams.update', $team), $input);
    }
}
