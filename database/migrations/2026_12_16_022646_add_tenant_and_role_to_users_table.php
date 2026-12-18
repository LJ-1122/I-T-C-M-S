<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')
                ->after('id')
                ->index()
                ->constrained('tenants')
                ->restrictOnDelete();

            $table->foreignId('role_id')
                ->after('tenant_id')
                ->index()
                ->constrained('roles')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Foreign keys must be dropped before the indexes that back them,
            // and SQLite cannot drop a column that is still indexed.
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['role_id']);
            $table->dropIndex(['tenant_id']);
            $table->dropIndex(['role_id']);
            $table->dropColumn(['tenant_id', 'role_id']);
        });
    }
};
