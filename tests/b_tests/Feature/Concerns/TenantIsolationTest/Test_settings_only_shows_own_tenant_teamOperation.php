<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_settings_only_shows_own_tenant_teamOperation
{
    public function test_settings_only_shows_own_tenant_team(): void
    {
        $this->actingAs($this->adminUser);
        $response = $this->get('/settings');
        $response->assertStatus(200);
        $response->assertDontSee($this->userB->email);
    }
}
