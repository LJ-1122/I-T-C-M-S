<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The fixed company roles. The names are written out rather than taken
     * from the CompanyRole enum, so that this migration never changes.
     *
     * @var array<string, string>
     */
    private const ROLES = [
        'company_admin' => 'Company Admin',
        'follow_up' => 'Follow-up',
        'technician' => 'Technician',
    ];

    public function up(): void
    {
        $now = now();

        // A database that ran the old seeder already has these rows: keep their ids.
        DB::table('roles')->upsert(
            array_map(fn (string $name, string $displayName) => [
                'name' => $name,
                'display_name' => $displayName,
                'is_system' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ], array_keys(self::ROLES), self::ROLES),
            ['name'],
            ['display_name', 'is_system'],
        );
    }

    public function down(): void
    {
        // Fails while users still have these roles, which protects their accounts.
        DB::table('roles')->whereIn('name', array_keys(self::ROLES))->delete();
    }
};
