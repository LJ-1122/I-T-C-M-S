<?php

namespace App\Http\Controllers\Platform;

use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Controller;
use App\Models\CompanyInvitation;
use App\Models\Tenant;
use App\Tenancy\TenantScope;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * The invitations and the companies. Only names, dates and totals: an
     * owner never sees the data inside a company.
     */
    public function __invoke(): Response
    {
        return Inertia::render('platform/Dashboard', [
            'invitations' => CompanyInvitation::query()
                ->with('usedByTenant:id,name')
                ->latest('id')
                ->limit(50)
                ->get()
                ->map(fn (CompanyInvitation $invitation): array => [
                    'id' => $invitation->id,
                    'email' => $invitation->email,
                    'status' => match (true) {
                        $invitation->used_at !== null => 'used',
                        $invitation->isUsable() => 'waiting',
                        default => 'expired',
                    },
                    'company' => $invitation->usedByTenant?->name,
                    'expires_at' => $invitation->expires_at->toIso8601String(),
                ]),
            'companies' => Tenant::query()
                // Counts only, across companies: the one place that may skip the tenant scope.
                ->withCount([
                    'users',
                    'workOrders' => fn ($query) => $query->withoutGlobalScope(TenantScope::class),
                    'workOrders as open_work_orders_count' => fn ($query) => $query->withoutGlobalScope(TenantScope::class)->whereIn('status', WorkOrderStatus::open()),
                ])
                ->latest('id')
                ->get()
                ->map(fn (Tenant $tenant): array => [
                    'id' => $tenant->id,
                    'name' => $tenant->name,
                    'users' => $tenant->users_count,
                    'work_orders' => $tenant->work_orders_count,
                    'open_work_orders' => $tenant->open_work_orders_count,
                    'registered_at' => $tenant->created_at?->toIso8601String(),
                ]),
        ]);
    }
}
