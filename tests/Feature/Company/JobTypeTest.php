<?php

namespace Tests\Feature\Company;

use App\Enums\CompanyRole;
use App\Models\JobType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

class JobTypeTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCompany();
    }

    public function test_a_company_admin_adds_renames_and_deletes_a_job_type(): void
    {
        $this->actingAs($this->admin)->post(route('job-types.store'), ['name' => 'Fiber'])->assertSessionHasNoErrors();
        $jobType = $this->inCompany(fn () => JobType::query()->where('name', 'Fiber')->sole());
        $this->assertSame($this->admin->tenant_id, $jobType->tenant_id);

        $this->put(route('job-types.update', $jobType), ['name' => 'Fiber repair'])->assertSessionHasNoErrors();
        $this->assertSame('Fiber repair', $this->inCompany(fn () => $jobType->refresh()->name));

        $this->delete(route('job-types.destroy', $jobType))->assertSessionHasNoErrors();
        $this->assertModelMissing($jobType);
    }

    public function test_a_name_is_unique_in_a_company_only(): void
    {
        $other = $this->userInTenant();
        $this->inCompany(fn () => JobType::factory()->create(['name' => 'Tower']), $other->tenant);

        $this->actingAs($this->admin)->post(route('job-types.store'), ['name' => $this->jobType->name])->assertSessionHasErrors('name');
        $this->post(route('job-types.store'), ['name' => 'Tower'])->assertSessionHasNoErrors();
        $this->get(route('job-types.index'))->assertInertia(fn (Assert $page) => $page->component('company/JobTypes')->has('jobTypes', 2));
    }

    public function test_a_used_job_type_cannot_be_deleted(): void
    {
        $this->workOrder();

        $this->actingAs($this->admin)->delete(route('job-types.destroy', $this->jobType))->assertSessionHasErrors('job_type');
        $this->assertModelExists($this->jobType);
    }

    public function test_a_job_type_that_gets_used_at_the_last_moment_is_kept(): void
    {
        JobType::deleting(fn () => $this->workOrder());

        $this->actingAs($this->admin)->delete(route('job-types.destroy', $this->jobType))->assertSessionHasErrors(['job_type' => __('messages.job_type_in_use')]);

        $this->assertModelExists($this->jobType);
    }

    public function test_a_job_type_of_another_company_is_not_found(): void
    {
        $this->actingAs($this->userInTenant());

        $this->put(route('job-types.update', $this->jobType), ['name' => 'X'])->assertNotFound();
        $this->delete(route('job-types.destroy', $this->jobType))->assertNotFound();
    }

    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_other_roles_cannot_manage_job_types(CompanyRole $role): void
    {
        $this->actingAs($this->userInTenant($role, $this->admin->tenant));

        $this->get(route('job-types.index'))->assertForbidden();
        $this->post(route('job-types.store'), ['name' => 'X'])->assertForbidden();
        $this->put(route('job-types.update', $this->jobType), ['name' => 'X'])->assertForbidden();
        $this->delete(route('job-types.destroy', $this->jobType))->assertForbidden();
    }
}
