<?php

namespace App\Http\Requests\Company;

use App\Enums\CompanyRole;
use App\Models\Role;
use App\Models\Team;
use App\Rules\TenantRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Exists;

class SaveTeamRequest extends FormRequest
{
    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $team = $this->route('team');
        $teamId = $team instanceof Team ? $team->id : null;

        return [
            'name' => ['required', 'string', 'max:100', TenantRule::unique('teams', 'name')->ignore($teamId)],
            'follow_up_id' => [
                'required',
                'integer',
                $this->userWithRole(CompanyRole::FollowUp),
                TenantRule::unique('teams', 'follow_up_id')->ignore($teamId),
            ],
            'technician_ids' => ['array'],
            'technician_ids.*' => ['integer', 'distinct', $this->userWithRole(CompanyRole::Technician)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['follow_up_id.unique' => __('messages.follow_up_has_a_team')];
    }

    private function userWithRole(CompanyRole $role): Exists
    {
        return TenantRule::exists('users')->where('role_id', Role::query()->where('name', $role->value)->valueOrFail('id'));
    }
}
