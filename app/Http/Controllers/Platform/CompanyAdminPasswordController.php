<?php

namespace App\Http\Controllers\Platform;

use App\Actions\CheckOwnerCode;
use App\Actions\IssueTemporaryPassword;
use App\Enums\CompanyRole;
use App\Http\Controllers\Controller;
use App\Models\PlatformOwner;
use App\Models\Tenant;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

/**
 * The way back in for a Company Admin who lost the password: nobody in the
 * company can help them, and there is no email yet.
 */
class CompanyAdminPasswordController extends Controller
{
    public function __invoke(
        Request $request,
        Tenant $tenant,
        #[CurrentUser('platform')] PlatformOwner $owner,
        CheckOwnerCode $checkCode,
        IssueTemporaryPassword $temporaryPassword,
    ): RedirectResponse {
        $admin = $tenant->users()->withCompanyRole(CompanyRole::CompanyAdmin)->sole();

        // The password opens all the data of a company, so an open session is not enough.
        $checkCode->handle($request, $owner);

        $password = $temporaryPassword->handle($admin);

        Log::notice('A platform owner gave a Company Admin a temporary password.', [
            'owner_id' => $owner->id,
            'tenant_id' => $tenant->id,
            'user_id' => $admin->id,
        ]);

        // Shown once: only a hash of the password is stored.
        Inertia::flash('credentials', ['name' => $admin->name, 'email' => $admin->email, 'password' => $password]);

        return to_route('platform.dashboard');
    }
}
