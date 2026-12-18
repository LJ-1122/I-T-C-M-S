<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'role_'.Str::lower(Str::random(12));

        return [
            'name' => $name,
            'display_name' => Str::headline($name),
            'is_system' => false,
        ];
    }
}
