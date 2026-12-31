<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_sso_routes_existOperation
{
    public function test_sso_routes_exist(): void
    {
        // SSO redirect without tenant should redirect to login
        $response = $this->get(route('sso.redirect', ['driver' => 'google-oauth']));
        $response->assertRedirect(route('login'));
    }
}
