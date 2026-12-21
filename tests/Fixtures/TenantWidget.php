<?php

namespace Tests\Fixtures;

use App\Models\User;
use App\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A business model that exists only in tests, so the tenant scope can be
 * tested before the first real business table.
 *
 * @property int $id
 * @property int $tenant_id
 * @property int|null $owner_id
 * @property string $name
 */
class TenantWidget extends Model
{
    use BelongsToTenant;

    protected $fillable = ['name', 'owner_id'];

    /**
     * Create the table the way a real business table must look. Call it inside
     * the test transaction: PostgreSQL rolls the table back with it.
     */
    public static function createTable(): void
    {
        Schema::create('tenant_widgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->string('name');
            $table->timestamps();

            $table->unique(['tenant_id', 'id']);
            $table->foreign(['tenant_id', 'owner_id'])->references(['tenant_id', 'id'])->on('users');
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
