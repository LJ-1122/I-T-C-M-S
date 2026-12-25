<?php

namespace App\Http\Controllers\Platform;

use App\Actions\IssueCompanyInvitation;
use App\Http\Controllers\Controller;
use App\Models\CompanyInvitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class InvitationController extends Controller
{
    public function store(Request $request, IssueCompanyInvitation $issue): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->string('email', strict: true))]);

        $email = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
        ])['email'];

        [, $link] = $issue->handle($email, (string) $request->user('platform')?->name);

        // Shown once: only a hash of the code is stored.
        Inertia::flash('invitation', ['email' => $email, 'link' => $link]);

        return to_route('platform.dashboard');
    }

    /**
     * Stop a link that was not used yet. The row stays, as a record.
     */
    public function destroy(CompanyInvitation $invitation): RedirectResponse
    {
        // The company may have registered while the panel was open.
        if ($invitation->used_at !== null) {
            Inertia::flash('toast', ['type' => 'info', 'message' => __('messages.invitation_already_used')]);

            return to_route('platform.dashboard');
        }

        if ($invitation->isUsable()) {
            $invitation->expires_at = now();
            $invitation->save();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.invitation_cancelled')]);

        return to_route('platform.dashboard');
    }
}
