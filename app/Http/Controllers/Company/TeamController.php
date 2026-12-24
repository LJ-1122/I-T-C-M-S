<?php

namespace App\Http\Controllers\Company;

use App\Actions\DeleteUnused;
use App\Actions\SaveTeam;
use App\Enums\CompanyRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Company\SaveTeamRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Only a Company Admin reaches it: see the role middleware on the routes.
 */
class TeamController extends Controller
{
    public function index(): Response
    {
        $people = fn (CompanyRole $role) => User::query()
            ->inCurrentTenant()
            ->withCompanyRole($role)
            ->orderBy('name')
            ->get(['id', 'name', 'team_id']);

        return Inertia::render('company/Teams', [
            'teams' => Team::query()->orderBy('name')->get(['id', 'name', 'follow_up_id']),
            'followUps' => $people(CompanyRole::FollowUp)->map->only(['id', 'name']),
            'technicians' => $people(CompanyRole::Technician)->map->only(['id', 'name', 'team_id']),
        ]);
    }

    public function store(SaveTeamRequest $request, SaveTeam $save): RedirectResponse
    {
        return $this->save($request, $save, new Team);
    }

    public function update(SaveTeamRequest $request, SaveTeam $save, Team $team): RedirectResponse
    {
        return $this->save($request, $save, $team);
    }

    /**
     * Only an empty team, so that its history always has a team to point to.
     */
    public function destroy(Team $team, DeleteUnused $delete): RedirectResponse
    {
        $delete->handle($team, 'team', __('messages.team_in_use'));

        return $this->saved();
    }

    private function save(SaveTeamRequest $request, SaveTeam $save, Team $team): RedirectResponse
    {
        $save->handle(
            $team->fill($request->safe()->only(['name', 'follow_up_id'])),
            array_map(intval(...), $request->validated('technician_ids', [])),
        );

        return $this->saved();
    }

    private function saved(): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.saved')]);

        return to_route('teams.index');
    }
}
