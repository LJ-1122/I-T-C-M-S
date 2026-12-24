<?php

namespace Tests\Feature;

use App\Enums\CompanyRole;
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
     * Each role with the route suffix and page component of its dashboard.
     */
    private const DASHBOARDS = [
        CompanyRole::CompanyAdmin->value => ['company-admin', 'dashboards/CompanyAdmin'],
        CompanyRole::FollowUp->value => ['follow-up', 'dashboards/FollowUp'],
        CompanyRole::Technician->value => ['technician', 'dashboards/Technician'],
    ];

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function ownDashboards(): array
    {
        $cases = [];

        foreach (self::DASHBOARDS as $role => [$route, $component]) {
            $cases[$role] = [$role, $route, $component];
        }

        return $cases;
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function otherDashboards(): array
    {
        $cases = [];

        foreach (array_keys(self::DASHBOARDS) as $role) {
            foreach (self::DASHBOARDS as $owner => [$route]) {
                if ($owner !== $role) {
                    $cases["{$role} opening {$route}"] = [$role, $route];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('ownDashboards')]
    public function test_users_can_open_the_dashboard_of_their_role(string $role, string $route, string $component): void
    {
        $this->actingAs(User::factory()->withRole(CompanyRole::from($role))->create())
            ->get(route("dashboard.{$route}"))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component($component)
                ->where('auth.role', $role)
                ->missing('auth.user.role')
            );
    }

    #[DataProvider('otherDashboards')]
    public function test_users_cannot_open_the_dashboard_of_another_role(string $role, string $route): void
    {
        $this->actingAs(User::factory()->withRole(CompanyRole::from($role))->create())
            ->get(route("dashboard.{$route}"))
            ->assertForbidden();
    }

    #[TestWith(['en', 'You are not authorized to open this page.'])]
    #[TestWith(['ar', 'غير مصرح لك بفتح هذه الصفحة.'])]
    public function test_the_forbidden_message_uses_the_current_language(string $locale, string $message): void
    {
        $this->actingAs(User::factory()->withRole(CompanyRole::Technician)->create())
            ->withSession(['locale' => $locale])
            ->get(route('dashboard.company-admin'))
            ->assertForbidden()
            ->assertSee($message);
    }

    #[TestWith(['company-admin'])]
    #[TestWith(['follow-up'])]
    #[TestWith(['technician'])]
    public function test_guests_are_redirected_from_the_dashboard_page_to_login(string $route): void
    {
        $this->get(route("dashboard.{$route}"))
            ->assertRedirect(route('login'));
    }

    #[TestWith(['/demo'])]
    #[TestWith(['/demo/company-admin'])]
    #[TestWith(['/demo/follow-up'])]
    #[TestWith(['/demo/technician'])]
    public function test_the_demo_pages_no_longer_exist(string $url): void
    {
        $this->get($url)->assertNotFound();
    }
}
