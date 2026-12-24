<?php

namespace Tests\Feature;

use App\Enums\CompanyRole;
use App\Enums\WorkOrderStatus;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkOrder;
use App\Tenancy\CurrentTenant;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_two_companies_with_work_in_every_status(): void
    {
        Storage::fake();

        $this->seed(DemoSeeder::class);
        // A second run changes nothing.
        $this->seed(DemoSeeder::class);

        $this->assertSame(2, Tenant::query()->count());

        foreach (Tenant::query()->get() as $tenant) {
            $statuses = app(CurrentTenant::class)->run($tenant, fn () => WorkOrder::query()->pluck('status')->unique());
            $this->assertCount(count(WorkOrderStatus::cases()), $statuses);
            $this->assertTrue($tenant->users()->whereRelation('role', 'name', CompanyRole::Technician)->whereNull('team_id')->exists());
        }

        $this->post(route('login.store'), ['email' => 'admin@demo-nakhla.test', 'password' => 'password']);
        $this->assertAuthenticatedAs(User::query()->where('email', 'admin@demo-nakhla.test')->sole());
    }

    public function test_it_refuses_to_run_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        try {
            $this->app->make(DemoSeeder::class)->run();
            $this->fail('The demo accounts were created in production.');
        } catch (RuntimeException) {
            $this->assertSame(0, User::query()->count());
        }
    }
}
