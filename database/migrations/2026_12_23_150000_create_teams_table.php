<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);

            // Every team has one Follow-up, and a Follow-up leads at most one team.
            $table->foreignId('follow_up_id')->unique();
            $table->timestamps();

            $table->unique(['tenant_id', 'id']);
            $table->unique(['tenant_id', 'name']);
            $table->foreign(['tenant_id', 'follow_up_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            // The team of a technician. The team of a Follow-up is teams.follow_up_id.
            $table->foreignId('team_id')->nullable();

            $table->index(['tenant_id', 'team_id']);
            $table->foreign(['tenant_id', 'team_id'])->references(['tenant_id', 'id'])->on('teams')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id', 'team_id']);
            $table->dropIndex(['tenant_id', 'team_id']);
            $table->dropColumn('team_id');
        });

        Schema::dropIfExists('teams');
    }
};
