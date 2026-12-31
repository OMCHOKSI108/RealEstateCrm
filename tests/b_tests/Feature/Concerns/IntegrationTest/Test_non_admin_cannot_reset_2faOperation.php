<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_non_admin_cannot_reset_2faOperation
{
    public function test_non_admin_cannot_reset_2fa(): void
    {
        $this->actingAsAdmin();
        $agent = $this->actingAsRole('agent');
        $response = $this->delete(route('settings.reset2fa', $this->adminUser));
        $response->assertStatus(403);
    }
}
