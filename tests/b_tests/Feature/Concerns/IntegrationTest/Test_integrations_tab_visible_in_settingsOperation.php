<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_integrations_tab_visible_in_settingsOperation
{
    public function test_integrations_tab_visible_in_settings(): void
    {
        $this->actingAsAdmin();
        $response = $this->get(route('settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Integrations');
        $response->assertSee('Require Two-Factor Authentication for All Users');
    }
}
