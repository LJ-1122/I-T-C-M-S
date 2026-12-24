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
        $role = $request->user('web')?->companyRole() ?? abort(403, __('auth.forbidden'));

        return to_route($role->dashboardRoute());
    }
}
