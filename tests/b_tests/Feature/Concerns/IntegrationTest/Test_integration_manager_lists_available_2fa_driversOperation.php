<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_integration_manager_lists_available_2fa_driversOperation
{
    public function test_integration_manager_lists_available_2fa_drivers(): void
    {
        $manager = new \App\Integrations\IntegrationManager();
        $drivers = $manager->getAvailableDrivers('2fa');
        $this->assertArrayHasKey('totp', $drivers);
        $this->assertEquals('Authenticator App (TOTP)', $drivers['totp']['name']);
        $this->assertFalse($drivers['totp']['requires_config']);
    }
}
