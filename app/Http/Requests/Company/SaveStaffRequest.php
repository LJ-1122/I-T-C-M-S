<?php

namespace App\Http\Requests\Company;

use App\Enums\CompanyRole;
use App\Models\User;
use App\Rules\TenantRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Creates a staff account, or corrects the name and email of an existing one.
 */
class SaveStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->staff() === null || $this->staff()->isStaff();
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower((string) $this->string('email', strict: true))]);
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->staff())],
        ];

        return $this->staff() !== null ? $rules : [
            ...$rules,
            'role' => ['required', Rule::enum(CompanyRole::class)->only([CompanyRole::FollowUp, CompanyRole::Technician])],
            // A Follow-up gets a team when the team is created.
            'team_id' => ['nullable', 'integer', 'prohibited_unless:role,'.CompanyRole::Technician->value, TenantRule::exists('teams')],
        ];
    }

    /**
     * An email is unique on the whole platform. The message does not say why,
     * so that it does not reveal an account of another company.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['email.unique' => __('messages.email_unavailable')];
    }

    private function staff(): ?User
    {
        $staff = $this->route('staff');

        return $staff instanceof User ? $staff : null;
    }
}
