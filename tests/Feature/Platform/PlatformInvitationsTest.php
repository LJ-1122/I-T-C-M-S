<?php

namespace Tests\Feature\Platform;

use App\Actions\IssueCompanyInvitation;
use App\Enums\CompanyRole;
use App\Models\CompanyInvitation;
use App\Models\PlatformOwner;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PlatformInvitationsTest extends TestCase
{
    use RefreshDatabase;

    private PlatformOwner $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = PlatformOwner::factory()->withTwoFactor()->create(['name' => 'Laith']);
    }

    public function test_an_owner_creates_a_link_that_registers_a_company(): void
    {
        $response = $this->actingAs($this->owner, 'platform')
            ->post(route('platform.invitations.store'), ['email' => 'Admin@Horizon.test'])
            ->assertRedirect(route('platform.dashboard'));

        $invitation = CompanyInvitation::sole();
        $this->assertSame('admin@horizon.test', $invitation->email);
        $this->assertSame('Laith', $invitation->issued_by);

        $flash = $response->baseResponse->getSession()?->get('inertia.flash_data');
        $this->assertStringContainsString('/register?invitation=', $flash['invitation']['link']);
        parse_str((string) parse_url($flash['invitation']['link'], PHP_URL_QUERY), $query);
        auth('platform')->logout();
        auth()->shouldUse('web');

        $this->post(route('register.store'), [
            'invitation_code' => $query['invitation'],
            'company_name' => 'Horizon Telecom',
            'name' => 'Test Admin',
            'email' => 'admin@horizon.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(User::sole()->hasVerifiedEmail());
    }

    public function test_the_panel_lists_invitations_and_companies_with_totals_only(): void
    {
        $tenant = Tenant::factory()->create(['name' => 'Horizon Telecom', 'phone' => '0790000000']);
        User::factory()->count(2)->for($tenant)->withRole(CompanyRole::Technician)->create();
        $issue = app(IssueCompanyInvitation::class);
        $issue->handle('waiting@example.test', 'Laith');
        $issue->handle('expired@example.test', 'Laith', now()->subMinute()->toImmutable());
        [$used] = $issue->handle('used@example.test', 'Laith');
        $used->used_at = now();
        $used->usedByTenant()->associate($tenant)->save();

        $this->actingAs($this->owner, 'platform')
            ->get(route('platform.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('platform/Dashboard')
                ->where('invitations.0.status', 'used')
                ->where('invitations.0.company', 'Horizon Telecom')
                ->where('invitations.1.status', 'expired')
                ->where('invitations.2.status', 'waiting')
                ->where('companies.0.name', 'Horizon Telecom')
                ->where('companies.0.users', 2)
                ->missing('invitations.0.code_hash')
                ->where('auth.user', null)
            )
            ->assertDontSee('0790000000');
    }

    public function test_a_new_link_stops_the_earlier_one_of_the_same_email(): void
    {
        $issue = app(IssueCompanyInvitation::class);
        [$first] = $issue->handle('admin@horizon.test', 'Laith');
        [$other] = $issue->handle('someone@else.test', 'Laith');

        [$second] = $issue->handle('admin@horizon.test', 'Laith');

        $this->assertFalse($first->refresh()->isUsable());
        $this->assertTrue($second->isUsable());
        $this->assertTrue($other->refresh()->isUsable());
    }

    public function test_an_owner_can_stop_a_link(): void
    {
        [$invitation, $link] = app(IssueCompanyInvitation::class)->handle('admin@horizon.test', 'Laith');

        $this->actingAs($this->owner, 'platform')
            ->delete(route('platform.invitations.destroy', $invitation))
            ->assertRedirect(route('platform.dashboard'));
        auth('platform')->logout();

        $this->get($link)->assertInertia(fn (Assert $page) => $page->where('invitationInvalid', true));
    }

    public function test_stopping_a_link_that_was_used_in_the_meantime_says_so(): void
    {
        [$invitation] = app(IssueCompanyInvitation::class)->handle('admin@horizon.test', 'Laith');
        $invitation->used_at = now();
        $invitation->usedByTenant()->associate(Tenant::factory()->create())->save();

        $response = $this->actingAs($this->owner, 'platform')->delete(route('platform.invitations.destroy', $invitation));

        $toast = $response->baseResponse->getSession()?->get('inertia.flash_data')['toast'];
        $this->assertSame(['info', __('messages.invitation_already_used')], [$toast['type'], $toast['message']]);
        $this->assertTrue($invitation->refresh()->expires_at->isFuture());
    }

    public function test_an_email_that_is_already_registered_is_refused(): void
    {
        $user = User::factory()->withRole(CompanyRole::CompanyAdmin)->create();

        $this->actingAs($this->owner, 'platform')
            ->post(route('platform.invitations.store'), ['email' => $user->email])
            ->assertSessionHasErrors('email');

        $this->assertSame(0, CompanyInvitation::count());
    }

    public function test_a_list_in_place_of_an_email_is_refused(): void
    {
        $this->actingAs($this->owner, 'platform')
            ->post(route('platform.invitations.store'), ['email' => ['admin@horizon.test']])
            ->assertSessionHasErrors('email');

        $this->assertSame(0, CompanyInvitation::count());
    }

    public function test_a_company_admin_cannot_create_or_stop_a_link(): void
    {
        [$invitation] = app(IssueCompanyInvitation::class)->handle('admin@horizon.test', 'Laith');
        $this->actingAs(User::factory()->withRole(CompanyRole::CompanyAdmin)->create());

        $this->post(route('platform.invitations.store'), ['email' => 'new@horizon.test'])->assertRedirect(route('platform.login'));
        $this->delete(route('platform.invitations.destroy', $invitation))->assertRedirect(route('platform.login'));

        $this->assertTrue($invitation->refresh()->isUsable());
        $this->assertSame(1, CompanyInvitation::count());
    }
}
