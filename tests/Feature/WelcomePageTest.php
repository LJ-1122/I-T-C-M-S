<?php

namespace Tests\Feature;

use App\Enums\CompanyRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_has_a_description_and_a_link_preview(): void
    {
        $description = 'Work orders for telecom contracting companies, from creation to approval.';

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<meta name="description" content="'.$description.'">', false)
            ->assertSee('<meta property="og:type" content="website">', false)
            ->assertSee('<meta property="og:title" content="TickLink">', false)
            ->assertSee('<meta property="og:description" content="'.$description.'">', false)
            ->assertSee('<meta property="og:url" content="'.route('home').'">', false)
            ->assertSee('<meta property="og:image" content="'.asset('og-image.png').'">', false);
    }

    public function test_the_preview_image_fits_the_limits_of_whatsapp(): void
    {
        $path = public_path('og-image.png');

        $this->assertFileExists($path);
        $this->assertSame([1200, 630], array_slice((array) getimagesize($path), 0, 2));
        $this->assertLessThan(600 * 1024, filesize($path));
    }

    public function test_the_description_follows_the_visitors_language(): void
    {
        $this->withUnencryptedCookie('locale', 'ar')
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<meta name="description" content="أوامر العمل لشركات مقاولات الاتصالات، من الإنشاء حتى الاعتماد.">', false);
    }

    public function test_the_whatsapp_number_is_sent_as_digits_only(): void
    {
        config(['services.whatsapp.number' => '+962 7-0000 0000']);

        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('whatsappNumber', '962700000000')
            );
    }

    #[TestWith([null])]
    #[TestWith([''])]
    public function test_no_whatsapp_number_is_sent_when_none_is_set(?string $number): void
    {
        config(['services.whatsapp.number' => $number]);

        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('whatsappNumber', null)
            );
    }

    #[TestWith([CompanyRole::CompanyAdmin])]
    #[TestWith([CompanyRole::FollowUp])]
    #[TestWith([CompanyRole::Technician])]
    public function test_users_of_each_role_can_open_the_page(CompanyRole $role): void
    {
        $user = User::factory()->withRole($role)->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('auth.user.id', $user->id)
                ->where('auth.role', $role->value)
            );
    }
}
