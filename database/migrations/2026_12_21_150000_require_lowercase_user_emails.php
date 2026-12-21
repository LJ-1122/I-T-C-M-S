<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sign-in lowercases the email, so an email stored with capitals could
     * never sign in. With every email lowercase, the existing unique index
     * also makes emails unique regardless of case.
     */
    public function up(): void
    {
        // Fails on the unique index if two users differ only in case: that
        // data needs a person to decide, so the migration stops.
        DB::statement('UPDATE users SET email = LOWER(email) WHERE email <> LOWER(email)');
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_email_lowercase CHECK (email = LOWER(email))');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT users_email_lowercase');
    }
};
