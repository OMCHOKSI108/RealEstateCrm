<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_admin_can_enable_2fa_enforcementOperation
{
    public function test_admin_can_enable_2fa_enforcement(): void
    {
        $this->actingAsAdmin();
        $response = $this->put(route('settings.updateSecurity'), ['require_2fa' => 1]);
        $response->assertRedirect();
        $this->assertTrue($this->tenant->fresh()->require_2fa);
    }
}
