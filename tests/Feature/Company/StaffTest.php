<?php

namespace Tests\Feature\Company;

use App\Enums\CompanyRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

class StaffTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpCompany();
    }

    public function test_the_list_shows_only_the_staff_of_the_company(): void
    {
        $this->userInTenant(CompanyRole::Technician);

        $this->actingAs($this->admin)->get(route('staff.index'))->assertInertia(fn (Assert $page) => $page
            ->component('company/Staff')
            ->has('staff', 2)
            ->where('staff', fn ($staff) => collect($staff)->pluck('id')->sort()->values()->all() === collect([$this->followUp->id, $this->technician->id])->sort()->values()->all()
                && collect($staff)->every(fn ($person) => $person['team'] === $this->team->name)));
    }

    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_a_company_admin_creates_an_account_with_a_temporary_password(CompanyRole $role): void
    {
        $this->actingAs($this->admin)->post(route('staff.store'), [
            'name' => 'Rami', 'email' => 'Rami@Example.com', 'role' => $role->value,
        ])->assertRedirect(route('staff.index'))->assertSessionHasNoErrors();

        $user = User::query()->where('email', 'rami@example.com')->sole();
        $password = session('inertia.flash_data')['credentials']['password'];

        $this->assertSame($this->admin->tenant_id, $user->tenant_id);
        $this->assertTrue($user->hasRole($role));
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertGreaterThanOrEqual(15, strlen($password));
        $this->assertTrue($user->temporary_password_expires_at?->isFuture());
    }

    public function test_an_admin_account_cannot_be_created_here(): void
    {
        $this->actingAs($this->admin)->post(route('staff.store'), [
            'name' => 'Rami', 'email' => 'rami@example.com', 'role' => CompanyRole::CompanyAdmin->value,
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'rami@example.com']);
    }

    public function test_a_technician_can_join_a_team_at_once_but_not_a_team_of_another_company(): void
    {
        $other = $this->userInTenant();
        $foreignTeam = $this->inCompany(fn () => Team::factory()->create(), $other->tenant);
        $new = fn (int $teamId, string $email, CompanyRole $role = CompanyRole::Technician) => $this->actingAs($this->admin)
            ->post(route('staff.store'), ['name' => 'Rami', 'email' => $email, 'role' => $role->value, 'team_id' => $teamId]);

        $new($foreignTeam->id, 'a@example.com')->assertSessionHasErrors('team_id');
        $new($this->team->id, 'b@example.com', CompanyRole::FollowUp)->assertSessionHasErrors('team_id');
        $new($this->team->id, 'c@example.com')->assertSessionHasNoErrors();

        $this->assertSame($this->team->id, User::query()->where('email', 'c@example.com')->value('team_id'));
    }

    public function test_a_used_email_is_refused_without_saying_that_another_company_has_it(): void
    {
        $other = $this->userInTenant();

        $this->actingAs($this->admin)
            ->post(route('staff.store'), ['name' => 'Rami', 'email' => $other->email, 'role' => CompanyRole::Technician->value])
            ->assertSessionHasErrors(['email' => __('messages.email_unavailable')]);
    }

    public function test_a_list_in_place_of_an_email_is_refused(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('staff.store'), ['name' => 'Rami', 'email' => ['rami@example.com'], 'role' => CompanyRole::Technician->value])->assertSessionHasErrors('email');
        $this->put(route('staff.update', $this->technician), ['name' => 'Rami', 'email' => ['rami@example.com']])->assertSessionHasErrors('email');

        $this->assertSame($this->technician->email, $this->technician->fresh()?->email);
    }

    public function test_a_company_admin_corrects_a_name_and_an_email(): void
    {
        $this->actingAs($this->admin)
            ->put(route('staff.update', $this->technician), ['name' => 'New name', 'email' => 'new@example.com', 'role' => CompanyRole::CompanyAdmin->value, 'tenant_id' => 999])
            ->assertSessionHasNoErrors();

        $this->technician->refresh();
        $this->assertSame(['New name', 'new@example.com'], [$this->technician->name, $this->technician->email]);
        $this->assertTrue($this->technician->hasRole(CompanyRole::Technician));
        $this->assertSame($this->admin->tenant_id, $this->technician->tenant_id);
    }

    public function test_a_reset_gives_a_new_password_and_stops_the_old_ways_in(): void
    {
        $technician = User::factory()->withRole(CompanyRole::Technician)->withTwoFactor()->for($this->admin->tenant)->create();
        $technician->forceFill(['google_id' => '110169484474386276334'])->save();
        $technician->passkeys()->forceCreate(['name' => 'Phone', 'credential_id' => 'abc', 'credential' => []]);

        $this->actingAs($this->admin)->post(route('staff.reset-password', $technician))->assertRedirect(route('staff.index'));

        $technician->refresh();
        $this->assertFalse(Hash::check('password', $technician->password));
        $this->assertFalse($technician->hasEnabledTwoFactorAuthentication());
        $this->assertSame(0, $technician->passkeys()->count());
        $this->assertNull($technician->google_id);
        $this->assertTrue($technician->temporary_password_expires_at?->isFuture());
    }

    public function test_a_google_account_connected_at_the_same_moment_is_removed(): void
    {
        $connected = false;
        User::retrieved(function (User $user) use (&$connected): void {
            // Right after the request has read the account.
            if (! $connected && $user->is($this->technician)) {
                $connected = DB::table('users')->where('id', $user->id)->update(['google_id' => '110169484474386276334']) === 1;
            }
        });

        $this->actingAs($this->admin)->post(route('staff.reset-password', $this->technician))->assertRedirect(route('staff.index'));

        $this->assertTrue($connected);
        $this->assertNull($this->technician->refresh()->google_id);
        $this->assertFalse(Hash::check('password', $this->technician->password));
    }

    public function test_an_admin_account_cannot_be_changed_or_reset_here(): void
    {
        $colleague = $this->userInTenant(CompanyRole::CompanyAdmin, $this->admin->tenant);

        $this->actingAs($this->admin)->post(route('staff.reset-password', $colleague))->assertForbidden();
        $this->put(route('staff.update', $colleague), ['name' => 'X', 'email' => 'x@example.com'])->assertForbidden();

        $this->assertTrue(Hash::check('password', $colleague->refresh()->password));
    }

    public function test_staff_of_another_company_are_not_found(): void
    {
        $this->actingAs($this->userInTenant());

        $this->post(route('staff.reset-password', $this->technician))->assertNotFound();
        $this->put(route('staff.update', $this->technician), ['name' => 'X', 'email' => 'x@example.com'])->assertNotFound();
        $this->assertTrue(Hash::check('password', $this->technician->refresh()->password));
    }

    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_other_roles_cannot_manage_staff(CompanyRole $role): void
    {
        $this->actingAs($this->userInTenant($role, $this->admin->tenant));

        $this->get(route('staff.index'))->assertForbidden();
        $this->post(route('staff.store'), ['name' => 'X', 'email' => 'x@example.com', 'role' => CompanyRole::Technician->value])->assertForbidden();
        $this->put(route('staff.update', $this->technician), ['name' => 'X', 'email' => 'x@example.com'])->assertForbidden();
        $this->post(route('staff.reset-password', $this->technician))->assertForbidden();
    }
}
