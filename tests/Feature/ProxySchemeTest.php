<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProxySchemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_assets_stay_on_http_for_plain_localhost_requests(): void
    {
        $response = $this->get('http://localhost/cabins');

        $response->assertOk();
        $response->assertSee('http://localhost/build/assets/', false);
        $response->assertDontSee('https://localhost/build/assets/', false);
    }

    public function test_assets_follow_the_forwarded_https_scheme_behind_the_tunnel(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'woodnest-tunnel.trycloudflare.com',
            'Host' => 'woodnest-tunnel.trycloudflare.com',
        ])->get('http://woodnest-tunnel.trycloudflare.com/cabins');

        $response->assertOk();
        $response->assertSee('https://woodnest-tunnel.trycloudflare.com/build/assets/', false);
        $response->assertDontSee('http://woodnest-tunnel.trycloudflare.com/build/assets/', false);
    }

    public function test_livewire_script_also_uses_the_forwarded_scheme(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'woodnest-tunnel.trycloudflare.com',
            'Host' => 'woodnest-tunnel.trycloudflare.com',
        ])->get('http://woodnest-tunnel.trycloudflare.com/cabins');

        $response->assertSee('https://woodnest-tunnel.trycloudflare.com/livewire-', false);
    }
}
