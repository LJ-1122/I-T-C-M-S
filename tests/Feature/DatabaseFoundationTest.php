<?php

namespace Tests\Feature;

use App\Enums\CompanyRole;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_factory_persists_a_tenant_and_a_role()
    {
        $user = User::factory()->create()->fresh();

        $this->assertInstanceOf(Tenant::class, $user->tenant);
        $this->assertInstanceOf(Role::class, $user->role);
        $this->assertSame('active', $user->tenant->status);
        $this->assertTrue($user->tenant->users->contains($user));
        $this->assertTrue($user->role->users->contains($user));
    }

    public function test_user_factory_accepts_an_existing_tenant_and_role()
    {
        $tenant = Tenant::factory()->create();
        $role = Role::factory()->create();

        $users = User::factory()->count(2)->for($tenant)->for($role)->create();

        $this->assertSame([$tenant->id], $users->pluck('tenant_id')->unique()->all());
        $this->assertSame([$role->id], $users->pluck('role_id')->unique()->all());
        $this->assertSame(1, Tenant::count());
        $this->assertSame(1, Role::where('is_system', false)->count());
    }

    public function test_tenant_and_role_are_not_mass_assignable_on_users()
    {
        $user = new User;

        $this->assertFalse($user->isFillable('tenant_id'));
        $this->assertFalse($user->isFillable('role_id'));
    }

    public function test_the_migrations_create_the_system_roles(): void
    {
        $this->assertSame(
            [
                'company_admin' => 'Company Admin',
                'follow_up' => 'Follow-up',
                'technician' => 'Technician',
            ],
            Role::orderBy('name')->pluck('display_name', 'name')->all(),
        );
        $this->assertSame(3, Role::where('is_system', true)->count());
        $this->assertSame(0, User::count());
        $this->assertDatabaseCount('permissions', 0);
    }

    public function test_every_company_role_has_a_system_role_row(): void
    {
        $this->assertEqualsCanonicalizing(
            array_column(CompanyRole::cases(), 'value'),
            Role::where('is_system', true)->pluck('name')->all(),
        );
    }

    public function test_the_role_is_read_from_the_database_once(): void
    {
        $user = User::factory()->withRole(CompanyRole::FollowUp)->create()->fresh();

        DB::enableQueryLog();
        $results = [
            $user->hasRole(CompanyRole::FollowUp),
            $user->hasRole(CompanyRole::Technician),
            $user->companyRole(),
        ];

        $this->assertSame([true, false, CompanyRole::FollowUp], $results);
        $this->assertCount(1, DB::getQueryLog());
    }

    public function test_invitations_record_the_consuming_tenant_and_protect_it_from_deletion()
    {
        $this->assertTrue(Schema::hasColumn('company_invitations', 'used_by_tenant_id'));

        $tenant = Tenant::factory()->create();

        DB::table('company_invitations')->insert([
            'code_hash' => hash('sha256', 'test-code'),
            'expires_at' => now()->addDay(),
            'used_at' => now(),
            'used_by_tenant_id' => $tenant->id,
        ]);

        $this->expectException(QueryException::class);

        $tenant->delete();
    }
}
