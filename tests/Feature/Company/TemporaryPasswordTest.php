<?php

namespace Tests\Feature\Company;

use App\Actions\IssueTemporaryPassword;
use App\Enums\CompanyRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class TemporaryPasswordTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    private User $technician;

    private string $password;

    protected function setUp(): void
    {
        parent::setUp();

        $this->technician = $this->userInTenant(CompanyRole::Technician);
        $this->password = app(IssueTemporaryPassword::class)->handle($this->technician);
    }

    public function test_the_user_must_choose_a_password_before_anything_else(): void
    {
        $this->signIn();

        foreach (['dashboard', 'dashboard.technician', 'work-orders.index', 'profile.edit', 'home'] as $page) {
            $this->get(route($page))->assertRedirect(route('temporary-password.edit'));
        }

        $this->get(route('temporary-password.edit'))
            ->assertInertia(fn (Assert $page) => $page->component('auth/ChangeTemporaryPassword'));
    }

    public function test_the_user_chooses_a_password_and_continues(): void
    {
        $this->signIn();
        $this->change('three quiet green ladders')->assertRedirect(route('dashboard'))->assertSessionHasNoErrors();

        $this->technician->refresh();
        $this->assertTrue(Hash::check('three quiet green ladders', $this->technician->password));
        $this->assertNull($this->technician->temporary_password_expires_at);
        $this->get(route('dashboard.technician'))->assertOk();
    }

    public function test_the_temporary_password_cannot_be_kept(): void
    {
        $this->signIn();

        $this->change($this->password)->assertSessionHasErrors('password');
        $this->assertNotNull($this->technician->refresh()->temporary_password_expires_at);
    }

    public function test_an_expired_temporary_password_does_not_open_anything(): void
    {
        $this->travel(IssueTemporaryPassword::DAYS)->days();
        $this->travel(1)->minute();
        $this->signIn();

        $this->get(route('dashboard'))->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_the_language_and_sign_out_still_work(): void
    {
        $this->signIn();

        $this->post(route('locale.update'), ['locale' => 'ar'])->assertSessionHasNoErrors();
        $this->post(route('logout'))->assertRedirect();

        $this->assertGuest();
    }

    public function test_a_user_with_a_normal_password_cannot_use_the_page(): void
    {
        $user = $this->userInTenant();
        $this->actingAs($user)->get(route('temporary-password.edit'))->assertRedirect(route('dashboard'));
        $this->change('three quiet green ladders')->assertForbidden();

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    private function signIn(): void
    {
        $this->post(route('login.store'), ['email' => $this->technician->email, 'password' => $this->password]);
        $this->assertAuthenticatedAs($this->technician);
    }

    private function change(string $password): TestResponse
    {
        return $this->put(route('temporary-password.update'), ['password' => $password, 'password_confirmation' => $password]);
    }
}
