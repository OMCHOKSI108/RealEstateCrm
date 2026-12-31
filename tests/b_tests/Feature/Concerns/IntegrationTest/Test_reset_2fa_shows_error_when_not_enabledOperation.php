<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_reset_2fa_shows_error_when_not_enabledOperation
{
    public function test_reset_2fa_shows_error_when_not_enabled(): void
    {
        $this->actingAsAdmin();
        $agent = $this->actingAsRole('agent');
        $this->actingAs($this->adminUser);
        $response = $this->delete(route('settings.reset2fa', $agent));
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }
}
