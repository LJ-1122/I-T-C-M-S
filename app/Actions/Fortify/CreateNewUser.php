<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\CompanyRole;
use App\Models\CompanyInvitation;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use RuntimeException;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Register a new company and its first Company Admin using an invitation.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $validated = Validator::make($input, [
            'company_name' => ['required', 'string', 'max:255'],
            'legal_name' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'string', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:30'],
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'invitation_code' => ['required', 'string', 'max:100'],
        ])->validate();

        return DB::transaction(function () use ($validated): User {
            // Lock the invitation row so concurrent registrations cannot both consume it.
            $invitation = CompanyInvitation::query()
                ->where('code_hash', CompanyInvitation::hashCode($validated['invitation_code']))
                ->lockForUpdate()
                ->first();

            // One message for unknown, expired and used codes, so none can be told apart.
            if ($invitation === null || ! $invitation->isUsable()) {
                throw ValidationException::withMessages([
                    'invitation_code' => __('auth.invitation_invalid'),
                ]);
            }

            $role = Role::query()
                ->where('name', CompanyRole::CompanyAdmin->value)
                ->where('is_system', true)
                ->first();

            if ($role === null) {
                throw new RuntimeException('The company_admin system role is missing. Run the migrations before registering companies.');
            }

            $tenant = Tenant::create([
                'name' => $validated['company_name'],
                'slug' => $this->uniqueSlug($validated['company_name']),
                'legal_name' => $validated['legal_name'] ?? null,
                'email' => $validated['company_email'] ?? null,
                'phone' => $validated['company_phone'] ?? null,
                'status' => 'active',
            ]);

            // tenant_id and role_id are not mass assignable; set them explicitly.
            $user = new User([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
            $user->tenant()->associate($tenant);
            $user->role()->associate($role);
            $user->save();

            $invitation->used_at = now();
            $invitation->usedByTenant()->associate($tenant);
            $invitation->save();

            return $user;
        });
    }

    /**
     * Build a unique tenant slug from the company name. Arabic names are transliterated.
     */
    private function uniqueSlug(string $companyName): string
    {
        $base = trim(Str::substr(Str::slug($companyName), 0, 100), '-');

        if ($base === '') {
            $base = 'company';
        }

        $slug = $base;

        while (Tenant::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(6));
        }

        return $slug;
    }
}
