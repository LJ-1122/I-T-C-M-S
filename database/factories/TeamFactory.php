<?php

namespace Database\Factories;

use App\Enums\CompanyRole;
use App\Models\Team;
use App\Models\User;
use App\Tenancy\CurrentTenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Creates the team in the current company, so run it inside CurrentTenant::run()
 * or with a signed-in user.
 *
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'follow_up_id' => fn (): int => User::factory()
                ->withRole(CompanyRole::FollowUp)
                ->create(['tenant_id' => app(CurrentTenant::class)->id()])
                ->id,
        ];
    }
}
