<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile.edit'));

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Test User',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('Test User', $user->refresh()->name);
    }

    public function test_the_email_cannot_be_changed_and_the_account_keeps_working(): void
    {
        $user = User::factory()->create(['email' => 'ali@example.com']);

        // A changed email could not be verified, and would lock the user out.
        $this->actingAs($user)
            ->patch(route('profile.update'), ['name' => 'Test User', 'email' => 'new@example.com'])
            ->assertSessionHasNoErrors();

        $this->assertSame('ali@example.com', $user->refresh()->email);
        $this->assertNotNull($user->email_verified_at);

        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => 'ali@example.com', 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_cannot_delete_their_own_account(): void
    {
        $user = User::factory()->create();

        // Deleting would leave a company without its admin and break the work
        // order history, so there is no delete route until deactivation exists.
        $this->actingAs($user)
            ->delete('/settings/profile', ['password' => 'password'])
            ->assertMethodNotAllowed();

        $this->assertNotNull($user->fresh());
        $this->assertAuthenticatedAs($user);
    }
}
