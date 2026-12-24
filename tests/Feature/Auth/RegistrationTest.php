<?php

namespace Tests\Feature\Auth;

use App\Enums\CompanyRole;
use App\Models\CompanyInvitation;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private const CODE = 'ABCD-EFGH-JKLM-NPQR-STUV-WXYZ';

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_a_valid_invitation_registers_an_active_company_and_its_first_admin()
    {
        $invitation = $this->createInvitation(self::CODE);

        $response = $this->post(route('register.store'), $this->registrationData());

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('dashboard', absolute: false));

        $tenant = Tenant::sole();
        $this->assertSame('Horizon Telecom', $tenant->name);
        $this->assertSame('horizon-telecom', $tenant->slug);
        $this->assertSame('Horizon Telecom LLC', $tenant->legal_name);
        $this->assertSame('info@horizon.test', $tenant->email);
        $this->assertSame('+966 11 000 0000', $tenant->phone);
        $this->assertSame('active', $tenant->status);

        $user = User::sole();
        $this->assertSame('Test Admin', $user->name);
        $this->assertSame('admin@horizon.test', $user->email);
        $this->assertTrue($user->tenant->is($tenant));
        $this->assertSame(CompanyRole::CompanyAdmin, $user->companyRole());
        $this->assertAuthenticatedAs($user);

        $invitation->refresh();
        $this->assertNotNull($invitation->used_at);
        $this->assertSame($tenant->id, $invitation->used_by_tenant_id);
    }

    public function test_registration_ignores_tenant_role_slug_and_status_sent_by_the_browser()
    {
        $this->createInvitation(self::CODE);
        $otherTenant = Tenant::factory()->create(['slug' => 'other-company']);
        $technician = Role::where('name', CompanyRole::Technician)->sole();

        $this->post(route('register.store'), $this->registrationData([
            'slug' => 'chosen-slug',
            'status' => 'pending',
            'tenant_id' => $otherTenant->id,
            'role_id' => $technician->id,
        ]))->assertSessionHasNoErrors();

        $user = User::sole();
        $this->assertNotSame($otherTenant->id, $user->tenant_id);
        $this->assertSame(CompanyRole::CompanyAdmin, $user->companyRole());
        $this->assertSame('horizon-telecom', $user->tenant->slug);
        $this->assertSame('active', $user->tenant->status);
    }

    public function test_invitation_codes_ignore_case_spaces_and_hyphens()
    {
        $this->createInvitation(self::CODE);

        $this->post(route('register.store'), $this->registrationData([
            'invitation_code' => ' abcd efgh-jklmnpqr stuv-wxyz ',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, Tenant::count());
    }

    #[DataProvider('unusableInvitations')]
    public function test_unusable_invitations_are_rejected_with_one_generic_error(string $state)
    {
        match ($state) {
            'unknown' => $this->createInvitation('ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ'),
            'expired' => $this->createInvitation(self::CODE, expiresAt: now()->subMinute()),
            'used' => $this->createInvitation(self::CODE, usedBy: Tenant::factory()->create()),
        };
        $tenantCount = Tenant::count();

        $response = $this->post(route('register.store'), $this->registrationData());

        $response->assertSessionHasErrors(['invitation_code' => __('auth.invitation_invalid')]);
        $this->assertGuest();
        $this->assertSame($tenantCount, Tenant::count());
        $this->assertSame(0, User::count());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unusableInvitations(): array
    {
        return [
            'unknown code' => ['unknown'],
            'expired invitation' => ['expired'],
            'already used invitation' => ['used'],
        ];
    }

    public function test_a_valid_invitation_link_shows_the_invited_email(): void
    {
        $this->createInvitation(self::CODE, email: 'admin@horizon.test');

        $this->get(route('register', ['invitation' => self::CODE]))
            ->assertOk()
            // The link holds the code, so other websites must not receive it.
            ->assertHeader('Referrer-Policy', 'same-origin')
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/Register')
                ->where('invitation', ['code' => self::CODE, 'email' => 'admin@horizon.test'])
                ->where('invitationInvalid', false)
            );
    }

    #[DataProvider('unusableInvitations')]
    public function test_an_unusable_invitation_link_does_not_say_why(string $state): void
    {
        match ($state) {
            'unknown' => $this->createInvitation('ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ', email: 'admin@horizon.test'),
            'expired' => $this->createInvitation(self::CODE, expiresAt: now()->subMinute(), email: 'admin@horizon.test'),
            'used' => $this->createInvitation(self::CODE, usedBy: Tenant::factory()->create(), email: 'admin@horizon.test'),
        };

        $this->get(route('register', ['invitation' => self::CODE]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('invitation', null)
                ->where('invitationInvalid', true)
            )
            ->assertDontSee('admin@horizon.test');
    }

    public function test_a_link_with_a_list_instead_of_a_code_is_unusable(): void
    {
        $this->get('/register?invitation[]='.self::CODE)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('invitationInvalid', true));
    }

    public function test_the_registration_page_without_a_link_asks_for_the_code(): void
    {
        $this->get(route('register'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('invitation', null)
                ->where('invitationInvalid', false)
            );
    }

    public function test_registering_with_an_invited_email_opens_the_admin_dashboard_without_a_verification_email(): void
    {
        Notification::fake();
        $this->createInvitation(self::CODE, email: 'admin@horizon.test');

        $this->followingRedirects()
            ->post(route('register.store'), $this->registrationData(['email' => 'Admin@Horizon.test']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('dashboards/CompanyAdmin'));

        $this->assertTrue(User::sole()->hasVerifiedEmail());
        Notification::assertNothingSent();
    }

    public function test_the_new_company_admin_can_sign_out_and_sign_in_again(): void
    {
        $this->createInvitation(self::CODE, email: 'admin@horizon.test');
        $this->post(route('register.store'), $this->registrationData())->assertSessionHasNoErrors();

        $this->post(route('logout'));
        $this->assertGuest();

        $this->followingRedirects()
            ->post(route('login.store'), ['email' => 'admin@horizon.test', 'password' => 'password'])
            ->assertInertia(fn (Assert $page) => $page->component('dashboards/CompanyAdmin'));
    }

    public function test_another_email_than_the_invited_one_is_refused_and_keeps_the_invitation(): void
    {
        $invitation = $this->createInvitation(self::CODE, email: 'admin@horizon.test');

        $this->post(route('register.store'), $this->registrationData(['email' => 'someone@else.test']))
            ->assertSessionHasErrors(['email' => __('auth.invitation_email')]);

        $this->assertGuest();
        $this->assertSame(0, Tenant::count());
        $this->assertNull($invitation->refresh()->used_at);
    }

    public function test_an_invitation_does_not_say_whether_another_email_has_an_account(): void
    {
        $invitation = $this->createInvitation(self::CODE, email: 'admin@horizon.test');
        User::factory()->create(['email' => 'taken@else.test']);

        foreach (['taken@else.test', 'Taken@Else.test', 'free@else.test'] as $email) {
            $this->post(route('register.store'), $this->registrationData(['email' => $email]))
                ->assertSessionHasErrors(['email' => __('auth.invitation_email')]);
        }

        $this->post(route('register.store'), $this->registrationData(['email' => '']))
            ->assertSessionHasErrors(['email' => 'The email field is required.']);

        $this->assertNull($invitation->refresh()->used_at);
    }

    public function test_an_invitation_without_an_email_still_needs_verification(): void
    {
        $this->createInvitation(self::CODE);

        $this->post(route('register.store'), $this->registrationData())->assertSessionHasNoErrors();

        $this->assertFalse(User::sole()->hasVerifiedEmail());
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
    }

    #[TestWith([CompanyRole::CompanyAdmin])]
    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_signed_in_users_who_open_an_invitation_go_to_their_own_dashboard(CompanyRole $role): void
    {
        $invitation = $this->createInvitation(self::CODE, email: 'admin@horizon.test');

        $this->actingAs(User::factory()->withRole($role)->create())
            ->get(route('register', ['invitation' => self::CODE]))
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertNull($invitation->refresh()->used_at);
    }

    public function test_an_invitation_cannot_be_used_twice()
    {
        $this->createInvitation(self::CODE);

        $this->post(route('register.store'), $this->registrationData())
            ->assertSessionHasNoErrors();
        auth()->logout();

        $this->post(route('register.store'), $this->registrationData([
            'company_name' => 'Second Company',
            'email' => 'second@company.test',
        ]))->assertSessionHasErrors(['invitation_code' => __('auth.invitation_invalid')]);

        $this->assertGuest();
        $this->assertSame(1, Tenant::count());
        $this->assertSame(1, User::count());
    }

    public function test_a_failure_after_the_company_is_created_rolls_back_everything()
    {
        $invitation = $this->createInvitation(self::CODE);

        // Fail after the tenant insert, inside the registration transaction.
        User::creating(fn () => throw new RuntimeException('Simulated failure'));

        $this->assertRegistrationThrows('Simulated failure');

        $this->assertSame(0, Tenant::count());
        $this->assertSame(0, User::count());
        $this->assertNull($invitation->refresh()->used_at);
        $this->assertNull($invitation->used_by_tenant_id);
    }

    public function test_registration_fails_safely_when_the_company_admin_role_is_missing()
    {
        Role::query()->delete();
        $invitation = $this->createInvitation(self::CODE);

        $this->assertRegistrationThrows('company_admin system role is missing');

        $this->assertSame(0, Role::count());
        $this->assertSame(0, Tenant::count());
        $this->assertSame(0, User::count());
        $this->assertNull($invitation->refresh()->used_at);
    }

    public function test_a_rejected_registration_keeps_the_invitation_and_does_not_flash_the_code()
    {
        $invitation = $this->createInvitation(self::CODE);
        User::factory()->create(['email' => 'admin@horizon.test']);
        $tenantCount = Tenant::count();

        $response = $this->post(route('register.store'), $this->registrationData());

        $response->assertSessionHasErrors('email');
        $response->assertSessionHas('_old_input.company_name', 'Horizon Telecom');
        $response->assertSessionMissing('_old_input.invitation_code');
        $this->assertSame($tenantCount, Tenant::count());
        $this->assertNull($invitation->refresh()->used_at);
    }

    public function test_arabic_company_names_get_unique_ascii_slugs()
    {
        $this->createInvitation(self::CODE);
        $this->createInvitation('2345-6789-ABCD-EFGH-JKLM-NPQR');

        $this->post(route('register.store'), $this->registrationData([
            'company_name' => 'شركة الأفق للاتصالات',
        ]))->assertSessionHasNoErrors();
        auth()->logout();

        $this->post(route('register.store'), $this->registrationData([
            'invitation_code' => '2345-6789-ABCD-EFGH-JKLM-NPQR',
            'company_name' => 'شركة الأفق للاتصالات',
            'email' => 'second@company.test',
        ]))->assertSessionHasNoErrors();

        $slugs = Tenant::pluck('slug');
        $this->assertCount(2, $slugs->unique());
        $slugs->each(fn (string $slug) => $this->assertMatchesRegularExpression('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug));
    }

    public function test_registration_submissions_are_limited_per_ip_address()
    {
        $invitation = $this->createInvitation(self::CODE);
        $wrongCode = $this->registrationData(['invitation_code' => 'ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ']);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('register.store'), $wrongCode)->assertSessionHasErrors('invitation_code');
        }

        // The limit applies before the code is checked: valid and invalid codes get the same response.
        $this->post(route('register.store'), $wrongCode)->assertTooManyRequests();
        $this->post(route('register.store'), $this->registrationData())->assertTooManyRequests();

        $this->assertGuest();
        $this->assertSame(0, Tenant::count());
        $this->assertNull($invitation->refresh()->used_at);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->post(route('register.store'), $this->registrationData())
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Tenant::count());
    }

    public function test_the_registration_limit_does_not_affect_login()
    {
        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $response = $this->post(route('register.store'), $this->registrationData());
        }
        $response->assertTooManyRequests();

        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_the_throttle_is_attached_once_to_fortifys_registration_route()
    {
        $routes = Route::getRoutes();

        $this->assertSame(['throttle:register'], array_values(array_filter(
            $routes->getByName('register.store')->middleware(),
            fn (string $middleware) => str_starts_with($middleware, 'throttle'),
        )));
        $this->assertNotContains('throttle:register', $routes->getByName('register')->middleware());
        $this->assertCount(1, array_filter(
            $routes->getRoutes(),
            fn ($route) => $route->uri() === 'register' && in_array('POST', $route->methods(), true),
        ));
    }

    private function assertRegistrationThrows(string $message): void
    {
        $this->withoutExceptionHandling();

        try {
            $this->post(route('register.store'), $this->registrationData());
            $this->fail('Registration was expected to throw.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString($message, $exception->getMessage());
        }

        $this->assertGuest();
    }

    private function createInvitation(string $code, ?CarbonInterface $expiresAt = null, ?Tenant $usedBy = null, ?string $email = null): CompanyInvitation
    {
        $invitation = new CompanyInvitation;
        $invitation->code_hash = CompanyInvitation::hashCode($code);
        $invitation->email = $email;
        $invitation->issued_by = 'test-suite';
        $invitation->expires_at = $expiresAt ?? now()->addDay();

        if ($usedBy !== null) {
            $invitation->used_at = now()->subHour();
            $invitation->usedByTenant()->associate($usedBy);
        }

        $invitation->save();

        return $invitation;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function registrationData(array $overrides = []): array
    {
        return [
            'invitation_code' => self::CODE,
            'company_name' => 'Horizon Telecom',
            'legal_name' => 'Horizon Telecom LLC',
            'company_email' => 'info@horizon.test',
            'company_phone' => '+966 11 000 0000',
            'name' => 'Test Admin',
            'email' => 'admin@horizon.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            ...$overrides,
        ];
    }

    public function test_without_a_usable_invitation_a_taken_email_is_not_revealed(): void
    {
        User::factory()->create(['email' => 'admin@horizon.test']);

        $this->post(route('register.store'), $this->registrationData(['invitation_code' => 'ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ-ZZZZ']))
            ->assertSessionHasErrors(['invitation_code' => __('auth.invitation_invalid')])
            ->assertSessionDoesntHaveErrors('email');

        $this->createInvitation(self::CODE);
        $this->post(route('register.store'), $this->registrationData())
            ->assertSessionHasErrors(['email' => __('messages.email_unavailable')]);
    }
}
