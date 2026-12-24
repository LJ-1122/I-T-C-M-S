<?php

namespace Tests\Feature\Company;

use App\Enums\WorkOrderStatus as S;
use App\Models\Team;
use App\Models\WorkOrder;
use App\Models\WorkOrderEvent;
use App\Models\WorkOrderRound;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

/**
 * The life cycle table of the product rules, one test per rule.
 */
class WorkOrderWorkflowTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();
        $this->setUpCompany();
    }

    public function test_a_work_order_goes_from_new_to_approved(): void
    {
        $workOrder = $this->workOrder();

        $this->press($this->followUp, $workOrder, 'assign', ['technician_id' => $this->technician->id])->assertSessionHasNoErrors();
        $this->press($this->technician, $workOrder, 'start')->assertSessionHasNoErrors();
        $this->photoFor($workOrder);
        $this->press($this->technician, $workOrder, 'submit', ['notes' => 'Done'])->assertSessionHasNoErrors();
        $this->press($this->followUp, $workOrder, 'return', ['reason' => 'Show the label'])->assertSessionHasNoErrors();
        $this->assertSame(S::Returned, $this->statusOf($workOrder));
        $this->photoFor($workOrder);
        $this->press($this->technician, $workOrder, 'submit', ['notes' => 'Label added'])->assertSessionHasNoErrors();
        $this->press($this->followUp, $workOrder, 'approve')->assertSessionHasNoErrors();

        $this->assertSame(S::Approved, $this->statusOf($workOrder));
        $this->assertSame(
            [['new', null], ['assigned', null], ['in_progress', null], ['submitted', null], ['returned', 'Show the label'], ['submitted', null], ['approved', null]],
            $this->events($workOrder)->map(fn (WorkOrderEvent $event) => [$event->to_status?->value, $event->reason])->all(),
        );
        $this->assertSame([$this->followUp->id, $this->technician->id], [$this->events($workOrder)[1]->user_id, $this->events($workOrder)[2]->user_id]);
        $this->assertSame(['Done', 'Label added'], $this->rounds($workOrder)->pluck('notes')->all());
    }

    /**
     * Each action with the statuses that allow it. Every other status must refuse.
     *
     * @return array<string, array{string, string, array<int, S>}>
     */
    public static function actions(): array
    {
        return [
            'assign' => ['assign', 'admin', [S::New, S::Assigned, S::InProgress, S::Returned]],
            'change the team' => ['change-team', 'admin', [S::New, S::Assigned]],
            'approve' => ['approve', 'admin', [S::Submitted]],
            'return' => ['return', 'admin', [S::Submitted]],
            'cancel' => ['cancel', 'admin', [S::New, S::Assigned, S::InProgress, S::Returned]],
            'start' => ['start', 'technician', [S::Assigned]],
            'submit' => ['submit', 'technician', [S::InProgress, S::Returned]],
        ];
    }

    /**
     * @param  array<int, S>  $allowed
     */
    #[DataProvider('actions')]
    public function test_an_action_works_only_from_the_right_status(string $action, string $who, array $allowed): void
    {
        $second = $this->technicianIn($this->team);
        $otherTeam = $this->inCompany(fn () => Team::factory()->create());
        $there = $this->technicianIn($otherTeam);
        $input = match ($action) {
            'assign' => ['technician_id' => $second->id],
            'change-team' => ['team_id' => $otherTeam->id, 'technician_id' => $there->id],
            'submit' => ['notes' => 'Done'],
            default => ['reason' => 'Because'],
        };

        foreach (S::cases() as $status) {
            $workOrder = $this->workOrder($status);

            if ($who === 'technician' && $workOrder->technician_id === null) {
                continue; // A technician does not see it at all.
            }

            if ($action === 'submit' && in_array($status, $allowed, true)) {
                $this->photoFor($workOrder);
            }

            $response = $this->press($this->{$who}, $workOrder, $action, $input);

            in_array($status, $allowed, true)
                ? $response->assertSessionHasNoErrors()
                : $response->assertSessionHasErrors('work_order');
            $this->assertSame(in_array($status, $allowed, true), $this->inCompany(fn () => $workOrder->fresh()->version) > $workOrder->version, "{$action} from {$status->value}");
        }
    }

    public function test_an_action_on_an_old_copy_of_the_page_is_refused(): void
    {
        $workOrder = $this->workOrder(S::Submitted);
        $this->press($this->followUp, $workOrder, 'approve')->assertSessionHasNoErrors();

        // The Company Admin still has the page from before the approval.
        $this->press($this->admin, $workOrder, 'return', ['reason' => 'No', 'version' => $workOrder->version])->assertSessionHasErrors('work_order');
        $this->assertSame(S::Approved, $this->statusOf($workOrder));
    }

    public function test_an_edit_that_comes_too_late_opens_the_work_order_with_the_reason(): void
    {
        $workOrder = $this->workOrder(S::Assigned);
        $this->press($this->technician, $workOrder, 'start')->assertSessionHasNoErrors();

        $this->actingAs($this->followUp->fresh())->from(route('work-orders.edit', $workOrder))
            ->put(route('work-orders.update', $workOrder), ['title' => 'Late', 'job_type_id' => $this->jobType->id, 'address' => 'Irbid', 'version' => $workOrder->version])
            ->assertRedirect(route('work-orders.show', $workOrder))
            ->assertSessionHasErrors(['work_order' => __('messages.work_order_changed')]);
        $this->assertNotSame('Late', $this->inCompany(fn () => $workOrder->fresh()->title));
    }

    public function test_two_people_who_assign_at_once_cannot_both_succeed(): void
    {
        $workOrder = $this->workOrder(S::Assigned);
        [$first, $second] = [$this->technicianIn($this->team), $this->technicianIn($this->team)];

        $this->press($this->admin, $workOrder, 'assign', ['technician_id' => $first->id, 'version' => $workOrder->version])->assertSessionHasNoErrors();
        $this->press($this->followUp, $workOrder, 'assign', ['technician_id' => $second->id, 'version' => $workOrder->version])->assertSessionHasErrors('work_order');

        $this->assertSame($first->id, $this->inCompany(fn () => $workOrder->fresh()->technician_id));
    }

    public function test_submitting_needs_notes_and_a_photo_of_the_current_round(): void
    {
        $workOrder = $this->workOrder(S::Returned);

        $this->press($this->technician, $workOrder, 'submit', ['notes' => 'Done'])->assertSessionHasErrors('photo');
        $this->photoFor($workOrder);
        $this->press($this->technician, $workOrder, 'submit', ['notes' => ' '])->assertSessionHasErrors('notes');
        $this->press($this->technician, $workOrder, 'submit', ['notes' => 'Done'])->assertSessionHasNoErrors();
    }

    public function test_returning_and_cancelling_need_a_reason(): void
    {
        $this->press($this->followUp, $this->workOrder(S::Submitted), 'return')->assertSessionHasErrors('reason');
        $this->press($this->followUp, $this->workOrder(), 'cancel')->assertSessionHasErrors('reason');
    }

    public function test_reassigning_work_in_progress_abandons_the_round_and_starts_again(): void
    {
        $workOrder = $this->workOrder(S::InProgress);
        $photo = $this->photoFor($workOrder);
        $new = $this->technicianIn($this->team);

        $this->press($this->followUp, $workOrder, 'assign', ['technician_id' => $new->id])->assertSessionHasNoErrors();

        $this->assertSame(S::Assigned, $this->statusOf($workOrder));
        $this->assertNotNull($this->rounds($workOrder)->sole()->abandoned_at);
        $this->assertModelExists($photo);
        $event = $this->events($workOrder)->last();
        $this->assertSame([$this->technician->id, $new->id], [$event->previous_technician_id, $event->technician_id]);

        $this->actingAs($this->technician->fresh())->get(route('work-orders.show', $workOrder))->assertNotFound();
        $this->press($new, $workOrder, 'start')->assertSessionHasNoErrors();
        $this->assertSame([$this->technician->id, $new->id], $this->rounds($workOrder)->pluck('technician_id')->all());
        $this->assertSame(0, $this->inCompany(fn () => $workOrder->openRound()->firstOrFail()->photos()->count()));
    }

    public function test_reassigning_returned_work_keeps_it_returned_with_a_fresh_round(): void
    {
        $workOrder = $this->workOrder(S::Returned);
        $new = $this->technicianIn($this->team);

        $this->press($this->admin, $workOrder, 'assign', ['technician_id' => $new->id])->assertSessionHasNoErrors();

        $this->assertSame(S::Returned, $this->statusOf($workOrder));
        $rounds = $this->rounds($workOrder);
        $this->assertSame([true, false, false], $rounds->map(fn (WorkOrderRound $round) => $round->submitted_at !== null)->all());
        $this->assertSame([false, true, false], $rounds->map(fn (WorkOrderRound $round) => $round->abandoned_at !== null)->all());
        $this->assertSame($new->id, $rounds->last()->technician_id);
    }

    public function test_changing_the_team_moves_the_technician_in_one_history_line(): void
    {
        $team = $this->inCompany(fn () => Team::factory()->create(['name' => 'South']));
        $there = $this->technicianIn($team);
        $workOrder = $this->workOrder(S::Assigned);
        $before = $this->events($workOrder)->count();

        $this->press($this->admin, $workOrder, 'change-team', ['team_id' => $team->id])->assertSessionHasErrors('technician_id');
        $this->press($this->admin, $workOrder, 'change-team', ['team_id' => $team->id, 'technician_id' => $this->technician->id])->assertSessionHasErrors('technician_id');
        $this->press($this->admin, $workOrder, 'change-team', ['team_id' => $team->id, 'technician_id' => $there->id])->assertSessionHasNoErrors();

        $moved = $this->inCompany(fn () => $workOrder->fresh());
        $this->assertSame([$team->id, $there->id, S::Assigned], [$moved->team_id, $moved->technician_id, $moved->status]);
        $this->assertCount($before + 1, $this->events($workOrder));
        $event = $this->events($workOrder)->last();
        $this->assertEquals(['old' => $this->team->name, 'new' => 'South'], $event->edits['team_id']);
        $this->assertSame([$this->technician->id, $there->id], [$event->previous_technician_id, $event->technician_id]);
    }

    public function test_a_new_work_order_changes_team_without_a_technician(): void
    {
        $team = $this->inCompany(fn () => Team::factory()->create());
        $workOrder = $this->workOrder();

        $this->press($this->admin, $workOrder, 'change-team', ['team_id' => $team->id])->assertSessionHasNoErrors();

        $moved = $this->inCompany(fn () => $workOrder->fresh());
        $this->assertSame([$team->id, null, S::New], [$moved->team_id, $moved->technician_id, $moved->status]);
    }

    public function test_an_edit_records_each_changed_field_with_its_old_and_new_value(): void
    {
        $workOrder = $this->workOrder(S::Assigned);
        $input = ['title' => 'Replace two routers', 'job_type_id' => $this->jobType->id, 'address' => 'Amman', 'scheduled_for' => '2027-01-05', 'version' => $workOrder->version];

        $this->actingAs($this->followUp->fresh())->put(route('work-orders.update', $workOrder), $input)->assertSessionHasNoErrors();

        $event = $this->events($workOrder)->last();
        $this->assertEquals([
            'title' => ['old' => 'Replace a router', 'new' => 'Replace two routers'],
            'scheduled_for' => ['old' => null, 'new' => '2027-01-05'],
        ], $event->edits);
        $this->assertSame($this->followUp->id, $event->user_id);
    }

    public function test_details_are_locked_once_the_work_starts(): void
    {
        foreach ([S::InProgress, S::Submitted, S::Returned, S::Approved, S::Cancelled] as $status) {
            $workOrder = $this->workOrder($status);

            $this->actingAs($this->admin->fresh())->put(route('work-orders.update', $workOrder), [
                'title' => 'Changed', 'job_type_id' => $this->jobType->id, 'address' => 'Amman', 'version' => $workOrder->version,
            ])->assertSessionHasErrors('work_order');
            $this->assertSame('Replace a router', $this->inCompany(fn () => $workOrder->fresh()->title));
        }
    }

    public function test_the_database_refuses_a_technician_of_another_company_and_a_wrong_status(): void
    {
        $workOrder = $this->workOrder();
        $foreign = $this->userInTenant();

        foreach ([['technician_id' => $foreign->id], ['status' => 'lost'], ['status' => 'assigned']] as $values) {
            try {
                DB::transaction(fn () => DB::table('work_orders')->where('id', $workOrder->id)->update($values));
                $this->fail('The database accepted '.json_encode($values));
            } catch (QueryException) {
                $this->assertSame(S::New, $this->statusOf($workOrder));
            }
        }
    }

    private function statusOf(WorkOrder $workOrder): S
    {
        return $this->inCompany(fn () => $workOrder->fresh()->status);
    }

    /**
     * @return Collection<int, WorkOrderEvent>
     */
    private function events(WorkOrder $workOrder): Collection
    {
        return $this->inCompany(fn () => $workOrder->events()->get());
    }

    /**
     * @return Collection<int, WorkOrderRound>
     */
    private function rounds(WorkOrder $workOrder): Collection
    {
        return $this->inCompany(fn () => $workOrder->rounds()->get());
    }
}
