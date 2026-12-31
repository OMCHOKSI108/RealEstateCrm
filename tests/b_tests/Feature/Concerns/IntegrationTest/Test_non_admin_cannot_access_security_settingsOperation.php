<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_non_admin_cannot_access_security_settingsOperation
{
    public function test_non_admin_cannot_access_security_settings(): void
    {
        $this->actingAsRole('agent');
        $response = $this->put(route('settings.updateSecurity'), ['require_2fa' => 1]);
        $response->assertStatus(403);
    }
}
