<?php

namespace App\Tenancy;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * The company that tenant-scoped queries belong to.
 *
 * It is the signed-in user's company, unless run() sets one for commands,
 * seeders and queued jobs. With neither, id() throws: it never falls back to
 * every company's rows.
 */
class CurrentTenant
{
    private ?int $tenantId = null;

    public function id(): int
    {
        if ($this->tenantId !== null) {
            return $this->tenantId;
        }

        $user = Auth::user();

        if ($user instanceof User) {
            return $user->tenant_id;
        }

        throw new MissingTenantException('No company is set. Sign in, or wrap the code in CurrentTenant::run().');
    }

    /**
     * Run the callback for the given company, then restore the previous one.
     *
     * @template TResult
     *
     * @param  callable(): TResult  $callback
     * @return TResult
     */
    public function run(Tenant|int $tenant, callable $callback): mixed
    {
        $previous = $this->tenantId;
        $this->tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;

        try {
            return $callback();
        } finally {
            $this->tenantId = $previous;
        }
    }
}
