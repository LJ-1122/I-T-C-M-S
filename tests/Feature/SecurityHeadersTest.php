<?php

namespace Tests\Feature;

use App\Enums\WorkOrderStatus;
use Illuminate\Contracts\Foundation\MaintenanceMode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Illuminate\Testing\TestResponse;
use Mockery\MockInterface;
use RuntimeException;
use Tests\Concerns\CreatesWorkOrders;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use CreatesWorkOrders, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The result must not depend on "npm run dev" running at the same time.
        Vite::useHotFile(storage_path('framework/testing/no-hot-file'));
    }

    public function test_a_page_has_the_security_headers(): void
    {
        $this->assertSecurityHeaders($this->get(route('login'))->assertOk());
    }

    public function test_a_redirect_has_the_security_headers(): void
    {
        $this->assertSecurityHeaders($this->get(route('dashboard'))->assertRedirect(route('login')));
    }

    public function test_a_json_response_has_the_security_headers(): void
    {
        $this->assertSecurityHeaders($this->getJson('/up')->assertOk()->assertExactJson(['status' => 'up']));
    }

    public function test_error_pages_have_the_security_headers(): void
    {
        Route::get('/broken', fn () => throw new RuntimeException('Broken'));

        $this->assertSecurityHeaders($this->get('/no-such-page')->assertNotFound());
        $this->assertSecurityHeaders($this->get('/broken')->assertInternalServerError());

        $this->mock(MaintenanceMode::class, function (MockInterface $mode): void {
            $mode->shouldReceive('active')->andReturnTrue();
            $mode->shouldReceive('data')->andReturn([]);
        });

        $this->assertSecurityHeaders($this->get(route('login'))->assertServiceUnavailable());
    }

    public function test_every_script_carries_a_nonce_that_changes_with_each_request(): void
    {
        $nonces = [];

        foreach ([1, 2] as $visit) {
            $response = $this->get(route('login'))->assertOk();
            $nonces[$visit] = $this->nonce($response);

            preg_match_all('/<script\b[^>]*>/', (string) $response->getContent(), $scripts);
            // The page data is JSON, which the browser never runs.
            $scripts = array_filter($scripts[0], fn (string $tag): bool => ! str_contains($tag, 'type="application/json"'));

            $this->assertGreaterThanOrEqual(2, count($scripts));

            foreach ($scripts as $script) {
                $this->assertStringContainsString('nonce="'.$nonces[$visit].'"', $script);
            }
        }

        $this->assertNotSame($nonces[1], $nonces[2]);
    }

    public function test_https_is_enforced_only_in_production_over_https(): void
    {
        $https = ['X-Forwarded-Proto' => 'https'];

        $this->get(route('login'), $https)->assertHeaderMissing('Strict-Transport-Security');

        $this->app['env'] = 'production';

        $this->get('http://localhost/login')->assertOk()->assertHeaderMissing('Strict-Transport-Security');
        $this->get('http://localhost/login', $https)->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_a_page_with_a_secret_in_its_address_keeps_its_stricter_referrer_policy(): void
    {
        foreach ([
            'no-referrer' => route('password.reset', 'token'),
            'same-origin' => route('register', ['invitation' => 'code']),
        ] as $policy => $address) {
            $response = $this->get($address)->assertOk();

            $this->assertSame([$policy], $response->headers->all('Referrer-Policy'));
        }
    }

    public function test_a_photo_keeps_its_own_headers(): void
    {
        Storage::fake();
        $this->setUpCompany();
        $photo = $this->photoFor($this->workOrder(WorkOrderStatus::InProgress));

        $response = $this->actingAs($this->admin)->get(route('photos.show', $photo))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Cache-Control', 'max-age=3600, private');

        $this->assertSame(['nosniff'], $response->headers->all('X-Content-Type-Options'));
        $this->assertSecurityHeaders($response);
    }

    public function test_the_vite_dev_server_works_without_a_content_security_policy(): void
    {
        $hotFile = (string) tempnam(sys_get_temp_dir(), 'hot');
        file_put_contents($hotFile, 'http://[::1]:5173');
        Vite::useHotFile($hotFile);

        try {
            $this->get('/up')
                ->assertOk()
                ->assertHeaderMissing('Content-Security-Policy')
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('X-Content-Type-Options', 'nosniff');
        } finally {
            unlink($hotFile);
        }
    }

    private function assertSecurityHeaders(TestResponse $response): void
    {
        $response
            ->assertHeader('Content-Security-Policy', implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'nonce-{$this->nonce($response)}'",
                "style-src 'self' 'unsafe-inline'",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
                "frame-ancestors 'none'",
            ]))
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), display-capture=(), geolocation=(), microphone=(), payment=(), usb=()')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
    }

    private function nonce(TestResponse $response): string
    {
        $policy = (string) $response->headers->get('Content-Security-Policy');

        $this->assertSame(1, preg_match("/'nonce-([A-Za-z0-9]{40})'/", $policy, $matches), "No nonce in: {$policy}");

        return $matches[1];
    }
}
