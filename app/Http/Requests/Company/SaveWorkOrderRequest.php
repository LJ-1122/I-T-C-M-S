<?php

namespace App\Http\Requests\Company;

use App\Enums\CompanyRole;
use App\Models\WorkOrder;
use App\Rules\TenantRule;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

/**
 * The details of a work order.
 */
class SaveWorkOrderRequest extends FormRequest
{
    /**
     * Asked before the details are checked, so that a work order out of sight
     * gives 404 and not a list of missing fields.
     */
    public function authorize(): Response
    {
        $workOrder = $this->route('work_order');

        return $workOrder instanceof WorkOrder
            ? Gate::inspect('manage', $workOrder)
            : Gate::inspect('create', WorkOrder::class);
    }

    /**
     * @return array<string, array<int, ValidationRule|string|object>>
     */
    public function rules(): array
    {
        $details = [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'job_type_id' => ['required', 'integer', TenantRule::exists('job_types')],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'scheduled_for' => ['nullable', 'date_format:Y-m-d'],
        ];

        return $this->route('work_order') !== null ? [
            ...$details,
            'version' => ['required', 'integer'],
        ] : [
            ...$details,
            // A Follow-up creates for their own team, so what they send is ignored.
            ...($this->user('web')?->hasRole(CompanyRole::CompanyAdmin) ? ['team_id' => ['required', 'integer', TenantRule::exists('teams')]] : []),
            'technician_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return $this->safe()->except(['version', 'team_id', 'technician_id']);
    }
}
