<?php

namespace App\Http\Controllers\Company;

use App\Actions\IssueTemporaryPassword;
use App\Enums\CompanyRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Company\SaveStaffRequest;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use App\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Follow-up and Technician accounts of a company. Only a Company Admin
 * reaches it: see the role middleware on the routes.
 */
class StaffController extends Controller
{
    public function index(): Response
    {
        $teams = Team::query()->orderBy('name')->get(['id', 'name', 'follow_up_id']);

        return Inertia::render('company/Staff', [
            'staff' => User::query()
                ->inCurrentTenant()
                ->withCompanyRole(CompanyRole::FollowUp, CompanyRole::Technician)
                ->with('role:id,name')
                ->orderBy('name')
                ->get()
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role?->name,
                    'team' => $teams->first(fn (Team $team): bool => $team->id === $user->team_id || $team->follow_up_id === $user->id)?->name,
                    'password' => match (true) {
                        $user->temporary_password_expires_at === null => 'own',
                        $user->temporary_password_expires_at->isPast() => 'expired',
                        default => 'temporary',
                    },
                ]),
            'teams' => $teams->map->only(['id', 'name']),
        ]);
    }

    public function store(SaveStaffRequest $request, IssueTemporaryPassword $temporaryPassword, CurrentTenant $tenant): RedirectResponse
    {
        $user = (new User)->forceFill([
            ...$request->safe()->only(['name', 'email']),
            'tenant_id' => $tenant->id(),
            'role_id' => Role::query()->where('name', $request->validated('role'))->valueOrFail('id'),
            'team_id' => $request->validated('team_id'),
            // No email is sent: the Company Admin knows the person.
            'email_verified_at' => now(),
        ]);

        return $this->showPassword($user, $temporaryPassword->handle($user));
    }

    public function update(SaveStaffRequest $request, User $staff): RedirectResponse
    {
        $staff->update($request->safe()->only(['name', 'email']));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.saved')]);

        return to_route('staff.index');
    }

    public function resetPassword(User $staff, IssueTemporaryPassword $temporaryPassword): RedirectResponse
    {
        abort_unless($staff->isStaff(), 403, __('auth.forbidden'));

        return $this->showPassword($staff, $temporaryPassword->handle($staff));
    }

    /**
     * Shown once: only a hash of the password is stored.
     */
    private function showPassword(User $user, string $password): RedirectResponse
    {
        Inertia::flash('credentials', ['name' => $user->name, 'email' => $user->email, 'password' => $password]);

        return to_route('staff.index');
    }
}
