<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_invitations', function (Blueprint $table) {
            $table->id();

            // SHA-256 hex digest of the invitation code. The raw code is never stored.
            $table->char('code_hash', 64)->unique();

            // Free-text label rather than a users foreign key: platform issuers
            // are conceptually separate from company users.
            $table->string('issued_by', 255)->nullable();

            // dateTime avoids MariaDB's implicit TIMESTAMP defaults and the 2038 limit.
            $table->dateTime('expires_at')->index();
            $table->dateTime('used_at')->nullable();

            // The company that consumed the invitation. Restrict keeps that trace intact.
            $table->foreignId('used_by_tenant_id')
                ->nullable()
                ->index()
                ->constrained('tenants')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_invitations');
    }
};
