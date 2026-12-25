<?php

namespace App\Http\Controllers\Settings;

use App\Concerns\PasswordValidationRules;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Where a user replaces a temporary password: the one that staff get from their
 * Company Admin, or a Company Admin from the platform owner.
 */
class TemporaryPasswordController extends Controller
{
    use PasswordValidationRules;

    public function edit(Request $request): Response|RedirectResponse
    {
        if ($this->user($request)->temporary_password_expires_at === null) {
            return to_route('dashboard');
        }

        return Inertia::render('auth/ChangeTemporaryPassword', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->user($request);

        // Without this, the page would let anyone at an open screen change a normal password.
        abort_if($user->temporary_password_expires_at === null, 403);

        $password = $request->validate(['password' => $this->passwordRules()])['password'];

        if (Hash::check($password, $user->password)) {
            throw ValidationException::withMessages(['password' => __('auth.same_as_temporary_password')]);
        }

        $user->forceFill(['password' => $password, 'temporary_password_expires_at' => null])->save();
        $request->session()->regenerate();

        return to_route('dashboard');
    }

    private function user(Request $request): User
    {
        return $request->user('web') ?? abort(403);
    }
}
