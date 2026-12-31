<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_admin_cannot_see_other_tenant_leadsOperation
{
    public function test_admin_cannot_see_other_tenant_leads(): void
    {
        \App\Models\Lead::factory()->create(['tenant_id' => $this->tenant->id, 'agent_id' => $this->adminUser->id, 'first_name' => 'TenantA_Lead']);
        \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id, 'first_name' => 'TenantB_Lead']);
        $this->actingAs($this->adminUser);
        $response = $this->get('/leads');
        $response->assertStatus(200);
        $response->assertSee('TenantA_Lead');
        $response->assertDontSee('TenantB_Lead');
    }
}
