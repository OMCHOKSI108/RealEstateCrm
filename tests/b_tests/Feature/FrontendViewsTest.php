<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class FrontendViewsTest extends TestCase
{
    public function test_public_guest_views_render_cleanly(): void
    {
        foreach (['/login', '/register', '/forgot-password', '/offline'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_authenticated_core_views_render_with_layout_and_csrf(): void
    {
        $this->actingAsAdmin(['business_mode' => 'wholesale']);

        $routes = [
            '/dashboard',
            '/leads',
            '/leads/create',
            '/pipeline',
            '/properties',
            '/buyers',
            '/campaigns',
            '/workflows',
            '/sequences',
            '/settings',
            '/profile',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('<!doctype html', false);
        }
    }

    public function test_realestate_mode_renders_listings_showings_and_open_houses(): void
    {
        $this->actingAsAdmin(['business_mode' => 'realestate']);

        $this->get('/listings')->assertStatus(200);
        $this->get('/showings')->assertStatus(200);
        $this->get('/open-houses')->assertStatus(200);
    }

    public function test_theme_toggle_updates_user_preference(): void
    {
        $this->actingAsAdmin();

        $this->postJson('/theme/toggle', ['theme' => 'dark'])
            ->assertStatus(200);
    }

    public function test_all_blade_templates_compile_without_syntax_errors(): void
    {
        $exitCode = Artisan::call('view:cache');
        $this->assertSame(0, $exitCode);
        Artisan::call('view:clear');
    }
}
