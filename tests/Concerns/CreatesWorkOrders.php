<?php

namespace Tests\Concerns;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Models\JobType;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPhoto;
use App\Tenancy\CurrentTenant;
use App\WorkOrders\WorkOrderWorkflow;
use Illuminate\Http\UploadedFile;
use Illuminate\Testing\TestResponse;

/**
 * A company with a team, and work orders that reached a status the real way:
 * through the workflow, step by step.
 */
trait CreatesWorkOrders
{
    use CreatesTenants;

    protected User $admin;

    protected User $followUp;

    protected User $technician;

    protected Team $team;

    protected JobType $jobType;

    protected function setUpCompany(): void
    {
        $this->admin = $this->userInTenant();
        $tenant = $this->admin->tenant;
        $this->followUp = $this->userInTenant(CompanyRole::FollowUp, $tenant);
        $this->inCompany(function (): void {
            $this->team = Team::factory()->create(['follow_up_id' => $this->followUp->id]);
            $this->jobType = JobType::factory()->create();
        });
        $this->technician = $this->technicianIn($this->team);
    }

    /**
     * @template TResult
     *
     * @param  callable(): TResult  $callback
     * @return TResult
     */
    protected function inCompany(callable $callback, ?Tenant $tenant = null): mixed
    {
        return app(CurrentTenant::class)->run($tenant ?? $this->admin->tenant_id, $callback);
    }

    protected function technicianIn(?Team $team, ?Tenant $tenant = null): User
    {
        $technician = $this->userInTenant(CompanyRole::Technician, $tenant ?? $this->admin->tenant);
        $technician->forceFill(['team_id' => $team?->id])->save();

        return $technician;
    }

    protected function workOrder(WorkOrderStatus $status = WorkOrderStatus::New, ?Team $team = null, ?User $technician = null): WorkOrder
    {
        return $this->inCompany(function () use ($status, $team, $technician): WorkOrder {
            $workflow = app(WorkOrderWorkflow::class);
            $technician ??= $this->technician;
            $workOrder = $workflow->create(
                $this->admin,
                ($team ?? $this->team)->id,
                ['title' => 'Replace a router', 'job_type_id' => $this->jobType->id, 'address' => 'Amman'],
                in_array($status, [WorkOrderStatus::New, WorkOrderStatus::Cancelled], true) ? null : $technician->id,
            );
            $version = fn (): int => (int) $workOrder->refresh()->version;

            if ($status === WorkOrderStatus::Cancelled) {
                $workflow->cancel($workOrder, $version(), $this->admin, 'Not needed');
            }

            if (! in_array($status, [WorkOrderStatus::New, WorkOrderStatus::Assigned, WorkOrderStatus::Cancelled], true)) {
                $workflow->start($workOrder, $version(), $technician);
            }

            if (in_array($status, [WorkOrderStatus::Submitted, WorkOrderStatus::Approved, WorkOrderStatus::Returned], true)) {
                $this->photoFor($workOrder);
                $workflow->submit($workOrder, $version(), $technician, 'Router replaced');
            }

            match ($status) {
                WorkOrderStatus::Approved => $workflow->approve($workOrder, $version(), $this->admin),
                WorkOrderStatus::Returned => $workflow->return($workOrder, $version(), $this->admin, 'The photo is dark'),
                default => null,
            };

            $workOrder->refresh();
            $this->assertSame($status, $workOrder->status);

            return $workOrder;
        });
    }

    /**
     * A photo in the round that is open now.
     */
    protected function photoFor(WorkOrder $workOrder): WorkOrderPhoto
    {
        return $this->inCompany(function () use ($workOrder): WorkOrderPhoto {
            $path = UploadedFile::fake()->create('site.jpg', 10, 'image/jpeg')->store('photos');
            $photo = (new WorkOrderPhoto)->forceFill([
                'work_order_round_id' => $workOrder->openRound()->firstOrFail()->id,
                'path' => $path,
                'mime_type' => 'image/jpeg',
                'size' => 10240,
            ]);
            $photo->save();

            return $photo;
        });
    }

    /**
     * Press a button on the current version of the work order.
     *
     * @param  array<string, mixed>  $input
     */
    protected function press(User $user, WorkOrder $workOrder, string $action, array $input = []): TestResponse
    {
        // A new user object, so that nothing it loaded earlier is reused.
        $this->actingAs($user->fresh());

        return $this->post(route("work-orders.{$action}", $workOrder), [
            'version' => $this->inCompany(fn (): int => (int) $workOrder->fresh()?->version, $workOrder->tenant),
            ...$input,
        ]);
    }
}
