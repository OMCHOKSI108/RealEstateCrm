<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_admin_can_disable_2fa_enforcementOperation
{
    public function test_admin_can_disable_2fa_enforcement(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['require_2fa' => true]);
        $this->assertTrue($this->tenant->fresh()->require_2fa);
        $response = $this->put(route('settings.updateSecurity'), ['require_2fa' => '0']);
        $response->assertRedirect();
        $this->assertFalse((bool) $this->tenant->fresh()->require_2fa);
    }
}
