<?php

namespace App\Http\Controllers\Company;

use App\Actions\DeleteUnused;
use App\Http\Controllers\Controller;
use App\Models\JobType;
use App\Rules\TenantRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Only a Company Admin reaches it: see the role middleware on the routes.
 */
class JobTypeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('company/JobTypes', [
            'jobTypes' => JobType::query()
                ->withCount('workOrders')
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        JobType::query()->create($this->validated($request));

        return $this->saved();
    }

    public function update(Request $request, JobType $jobType): RedirectResponse
    {
        $jobType->update($this->validated($request, $jobType));

        return $this->saved();
    }

    public function destroy(JobType $jobType, DeleteUnused $delete): RedirectResponse
    {
        $delete->handle($jobType, 'job_type', __('messages.job_type_in_use'));

        return $this->saved();
    }

    /**
     * @return array{name: string}
     */
    private function validated(Request $request, ?JobType $jobType = null): array
    {
        /** @var array{name: string} */
        return $request->validate([
            'name' => ['required', 'string', 'max:100', TenantRule::unique('job_types', 'name')->ignore($jobType)],
        ]);
    }

    private function saved(): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.saved')]);

        return to_route('job-types.index');
    }
}
