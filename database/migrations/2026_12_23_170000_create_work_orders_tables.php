<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();

            // Counts from 1 in every company. This is the number that people see.
            $table->unsignedInteger('number');
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->foreignId('job_type_id');
            $table->foreignId('team_id');
            $table->foreignId('technician_id')->nullable();
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->string('address', 255);
            $table->date('scheduled_for')->nullable();
            $table->string('status', 20);

            // Grows with every change, so an action on an old copy of the page is refused.
            $table->unsignedInteger('version')->default(1);
            $table->foreignId('created_by');
            $table->timestamps();

            $table->unique(['tenant_id', 'id']);
            $table->unique(['tenant_id', 'number']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'team_id', 'status']);
            $table->index(['tenant_id', 'technician_id', 'status']);
            $table->index(['tenant_id', 'job_type_id']);

            $table->foreign(['tenant_id', 'job_type_id'])->references(['tenant_id', 'id'])->on('job_types')->restrictOnDelete();
            $table->foreign(['tenant_id', 'team_id'])->references(['tenant_id', 'id'])->on('teams')->restrictOnDelete();
            $table->foreign(['tenant_id', 'technician_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
            $table->foreign(['tenant_id', 'created_by'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
        });

        DB::statement("ALTER TABLE work_orders ADD CONSTRAINT work_orders_status_check CHECK (status IN ('new', 'assigned', 'in_progress', 'submitted', 'approved', 'returned', 'cancelled'))");
        DB::statement("ALTER TABLE work_orders ADD CONSTRAINT work_orders_technician_check CHECK (technician_id IS NOT NULL OR status IN ('new', 'cancelled'))");

        // What a technician sends for review: notes and photos, once per attempt.
        Schema::create('work_order_rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->foreignId('work_order_id');
            $table->unsignedSmallInteger('number');
            $table->foreignId('technician_id');
            $table->text('notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('abandoned_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'id']);
            $table->unique(['tenant_id', 'work_order_id', 'number']);
            $table->foreign(['tenant_id', 'work_order_id'])->references(['tenant_id', 'id'])->on('work_orders')->restrictOnDelete();
            $table->foreign(['tenant_id', 'technician_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
        });

        // A work order has at most one round that is still open.
        DB::statement('CREATE UNIQUE INDEX work_order_rounds_one_open ON work_order_rounds (work_order_id) WHERE submitted_at IS NULL AND abandoned_at IS NULL');

        Schema::create('work_order_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->foreignId('work_order_round_id');
            $table->string('path');
            $table->string('mime_type', 50);
            $table->unsignedInteger('size');
            $table->timestamps();

            $table->unique(['tenant_id', 'id']);
            $table->index(['tenant_id', 'work_order_round_id']);
            $table->foreign(['tenant_id', 'work_order_round_id'])->references(['tenant_id', 'id'])->on('work_order_rounds')->restrictOnDelete();
        });

        // The history. Rows are only added, never changed.
        Schema::create('work_order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->restrictOnDelete();
            $table->foreignId('work_order_id');
            $table->foreignId('user_id');
            $table->string('type', 20);
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20)->nullable();
            $table->foreignId('previous_technician_id')->nullable();
            $table->foreignId('technician_id')->nullable();
            $table->text('reason')->nullable();

            // For an edit: each changed field with its old and new value.
            $table->jsonb('edits')->nullable();
            $table->timestamp('created_at');

            $table->index(['tenant_id', 'work_order_id']);
            $table->foreign(['tenant_id', 'work_order_id'])->references(['tenant_id', 'id'])->on('work_orders')->restrictOnDelete();
            $table->foreign(['tenant_id', 'user_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
            $table->foreign(['tenant_id', 'previous_technician_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
            $table->foreign(['tenant_id', 'technician_id'])->references(['tenant_id', 'id'])->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_events');
        Schema::dropIfExists('work_order_photos');
        Schema::dropIfExists('work_order_rounds');
        Schema::dropIfExists('work_orders');
    }
};
