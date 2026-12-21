<?php

namespace Tests\Feature;

use App\Enums\CompanyRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_locale_is_english_with_ltr_document_attributes(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('lang="en" dir="ltr"', false);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('locale', 'en')
            ->where('supportedLocales', ['en', 'ar'])
        );
        $this->assertSame('en', app()->getLocale());
    }

    public function test_guest_can_switch_locale_to_arabic_and_it_persists_across_requests(): void
    {
        $response = $this->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'ar']);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('locale', 'ar');
        $response->assertPlainCookie('locale', 'ar');

        $followUp = $this->get(route('home'));

        $followUp->assertOk();
        $followUp->assertSee('lang="ar" dir="rtl"', false);
        $followUp->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('locale', 'ar')
        );
        $this->assertSame('ar', app()->getLocale());
    }

    public function test_locale_persists_from_cookie_without_session_and_applies_to_authenticated_pages(): void
    {
        $user = User::factory()->withRole(CompanyRole::CompanyAdmin)->create();

        $dashboardResponse = $this->actingAs($user)
            ->withUnencryptedCookie('locale', 'ar')
            ->get(route('dashboard.company-admin'));

        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('lang="ar" dir="rtl"', false);
        $dashboardResponse->assertInertia(fn (Assert $page) => $page
            ->component('dashboards/CompanyAdmin')
            ->where('locale', 'ar')
        );
        $this->assertSame('ar', app()->getLocale());

        $appearanceResponse = $this->actingAs($user)
            ->withUnencryptedCookie('locale', 'ar')
            ->withUnencryptedCookie('appearance', 'dark')
            ->get(route('appearance.edit'));

        $appearanceResponse->assertOk();
        $appearanceResponse->assertSee('lang="ar" dir="rtl"', false);
        $appearanceResponse->assertSee('dark', false);
        $appearanceResponse->assertInertia(fn (Assert $page) => $page
            ->component('settings/Appearance')
            ->where('locale', 'ar')
        );
    }

    public function test_switching_back_to_english_restores_ltr(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->from(route('login'))
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('locale', 'en')
            ->assertPlainCookie('locale', 'en');

        $loginResponse = $this->get(route('login'));

        $loginResponse->assertOk();
        $loginResponse->assertSee('lang="en" dir="ltr"', false);
        $loginResponse->assertInertia(fn (Assert $page) => $page
            ->component('auth/Login')
            ->where('locale', 'en')
        );
    }

    public function test_invalid_locale_is_rejected_and_validation_uses_active_laravel_locale(): void
    {
        $response = $this->withSession(['locale' => 'ar'])
            ->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'fr']);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors('locale');
        $this->assertSame('ar', app()->getLocale());
        $this->assertStringContainsString(
            'غير صالحة',
            session('errors')->first('locale'),
        );
    }
}
