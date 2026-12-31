<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_integration_manager_returns_totp_by_defaultOperation
{
    public function test_integration_manager_returns_totp_by_default(): void
    {
        $manager = new \App\Integrations\IntegrationManager();
        $provider = $manager->get2faProvider();
        $this->assertEquals('totp', $provider->driver());
        $this->assertEquals('Authenticator App (TOTP)', $provider->name());
    }
}
