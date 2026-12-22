<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_forwarded_https_requests_generate_https_urls(): void
    {
        $this->get('/login', ['X-Forwarded-Proto' => 'https'])->assertOk();

        $this->assertTrue(request()->isSecure());
        $this->assertStringStartsWith('https://', asset('build/app.js'));
        $this->assertStringStartsWith('https://', route('login'));
    }

    public function test_the_client_ip_comes_from_the_forwarded_header(): void
    {
        $this->get('/login', ['X-Forwarded-For' => '203.0.113.10'])->assertOk();

        $this->assertSame('203.0.113.10', request()->ip());
    }

    public function test_a_forged_client_ip_before_the_real_one_is_ignored(): void
    {
        $this->get('/login', ['X-Forwarded-For' => '198.51.100.7, 203.0.113.10'])->assertOk();

        $this->assertSame('203.0.113.10', request()->ip());
    }

    public function test_the_client_ip_comes_from_the_real_ip_header(): void
    {
        $this->get('/login', [
            'X-Real-IP' => '203.0.113.10',
            'X-Forwarded-For' => '203.0.113.10, 192.0.2.50',
        ])->assertOk();

        $this->assertSame('203.0.113.10', request()->ip());
    }

    public function test_clients_behind_the_same_proxy_have_different_ips(): void
    {
        foreach (['203.0.113.10', '203.0.113.20'] as $clientIp) {
            $this->get('/login', [
                'X-Real-IP' => $clientIp,
                'X-Forwarded-For' => "{$clientIp}, 192.0.2.50",
            ])->assertOk();

            $this->assertSame($clientIp, request()->ip());
        }
    }

    public function test_an_invalid_real_ip_is_ignored(): void
    {
        $this->get('/login', [
            'X-Real-IP' => 'not-an-ip',
            'X-Forwarded-For' => '203.0.113.10',
        ])->assertOk();

        $this->assertSame('203.0.113.10', request()->ip());
    }

    public function test_the_forwarded_host_is_ignored(): void
    {
        $this->get('/login', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'attacker.example',
        ])->assertOk();

        $this->assertStringStartsWith('https://', route('login'));
        $this->assertStringNotContainsString('attacker.example', route('login'));
    }
}
