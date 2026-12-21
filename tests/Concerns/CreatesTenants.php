<?php

namespace Tests\Concerns;

use App\Enums\CompanyRole;
use App\Models\Tenant;
use App\Models\User;

/**
 * Helpers for the isolation tests that every feature needs.
 */
trait CreatesTenants
{
    /**
     * A user with the given role, in the given company or a new one.
     */
    protected function userInTenant(CompanyRole $role = CompanyRole::CompanyAdmin, ?Tenant $tenant = null): User
    {
        return User::factory()
            ->withRole($role)
            ->for($tenant ?? Tenant::factory())
            ->create();
    }

    /**
     * Assert that a user of another company gets 404 at the given URL.
     */
    protected function assertNotFoundForAnotherTenant(string $url, CompanyRole $role = CompanyRole::CompanyAdmin): void
    {
        $this->actingAs($this->userInTenant($role))
            ->get($url)
            ->assertNotFound();
    }
}
