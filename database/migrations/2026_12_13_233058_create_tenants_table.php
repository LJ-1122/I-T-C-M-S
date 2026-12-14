
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('slug', 150)->unique();

            $table->string('legal_name', 255)->nullable();

            $table->string('email', 255)->nullable();
            $table->string('phone', 30)->nullable();

            $table->string('status', 20)
                ->default('pending')
                ->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
