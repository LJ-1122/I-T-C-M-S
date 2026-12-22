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
