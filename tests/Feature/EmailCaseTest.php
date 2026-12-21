<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Sign-in lowercases the email, so a stored email must be lowercase too, or
 * its owner could not sign in. The HTTP forms already lowercase it; these
 * tests cover every other way a user is saved.
 */
class EmailCaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_model_saves_the_email_in_lowercase(): void
    {
        $user = User::factory()->create(['email' => 'Ali.Haddad@Example.COM']);

        $this->assertSame('ali.haddad@example.com', $user->fresh()->email);
    }

    public function test_the_model_lowercases_a_changed_email(): void
    {
        $user = User::factory()->create();

        $user->update(['email' => 'New.Address@Example.com']);

        $this->assertSame('new.address@example.com', $user->fresh()->email);
    }

    public function test_two_users_cannot_share_an_email_in_different_case(): void
    {
        User::factory()->create(['email' => 'ali@example.com']);

        $this->expectException(QueryException::class);

        User::factory()->create(['email' => 'ALI@example.com']);
    }

    public function test_the_database_refuses_an_email_with_capital_letters(): void
    {
        $user = User::factory()->create();

        $this->expectException(QueryException::class);

        // Written past the model on purpose: the check constraint is the last line of defence.
        DB::transaction(fn () => DB::table('users')->where('id', $user->id)->update(['email' => 'Ali@example.com']));
    }

    public function test_a_user_saved_in_mixed_case_can_sign_in(): void
    {
        $user = User::factory()->create(['email' => 'Ali@Example.com']);

        $this->post(route('login.store'), ['email' => 'ALI@example.com', 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
    }
}
