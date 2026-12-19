<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class RoleDashboardPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function dashboards(): array
    {
        return [
            'company admin' => ['company-admin', 'dashboards/CompanyAdmin'],
            'follow-up' => ['follow-up', 'dashboards/FollowUp'],
            'technician' => ['technician', 'dashboards/Technician'],
        ];
    }

    #[DataProvider('dashboards')]
    public function test_authenticated_users_can_open_the_dashboard_page(string $route, string $component): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route("dashboard.{$route}"))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component($component));
    }

    #[TestWith(['company-admin'])]
    #[TestWith(['follow-up'])]
    #[TestWith(['technician'])]
    public function test_guests_are_redirected_from_the_dashboard_page_to_login(string $route): void
    {
        $this->get(route("dashboard.{$route}"))
            ->assertRedirect(route('login'));
    }

    #[DataProvider('dashboards')]
    public function test_guests_can_open_the_demo_page(string $route, string $component): void
    {
        $this->get(route("demo.{$route}"))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component($component));
    }
}
