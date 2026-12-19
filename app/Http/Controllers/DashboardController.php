<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Send the user to the dashboard of their role.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        return match ($request->user()?->role?->name) {
            'company_admin' => to_route('dashboard.company-admin'),
            'follow_up' => to_route('dashboard.follow-up'),
            'technician' => to_route('dashboard.technician'),
            default => abort(403, __('auth.forbidden')),
        };
    }
}
