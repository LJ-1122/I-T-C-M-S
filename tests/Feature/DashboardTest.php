<?php

namespace Tests\Feature;

use App\Enums\CompanyRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_unverified_users_are_redirected_to_the_verification_notice(): void
    {
        $this->actingAs(User::factory()->withRole(CompanyRole::CompanyAdmin)->unverified()->create())
            ->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));
    }

    #[TestWith([CompanyRole::CompanyAdmin, 'dashboard.company-admin'])]
    #[TestWith([CompanyRole::FollowUp, 'dashboard.follow-up'])]
    #[TestWith([CompanyRole::Technician, 'dashboard.technician'])]
    public function test_users_are_redirected_to_the_dashboard_of_their_role(CompanyRole $role, string $route): void
    {
        $this->actingAs(User::factory()->withRole($role)->create())
            ->get(route('dashboard'))
            ->assertRedirect(route($route));
    }

    public function test_users_with_a_role_that_has_no_dashboard_are_refused(): void
    {
        $this->actingAs(User::factory()->for(Role::factory())->create())
            ->get(route('dashboard'))
            ->assertForbidden();
    }

    public function test_logging_in_ends_on_the_dashboard_of_the_users_role(): void
    {
        $user = User::factory()->withRole(CompanyRole::Technician)->create();

        $this->followingRedirects()
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('dashboards/Technician'));
    }
}
