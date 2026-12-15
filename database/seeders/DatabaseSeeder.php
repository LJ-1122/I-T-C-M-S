<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $systemRoles = [
            'company_admin' => 'Company Admin',
            'follow_up' => 'Follow-up',
            'technician' => 'Technician',
        ];

        foreach ($systemRoles as $name => $displayName) {
            Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $displayName, 'is_system' => true],
            );
        }
    }
}
