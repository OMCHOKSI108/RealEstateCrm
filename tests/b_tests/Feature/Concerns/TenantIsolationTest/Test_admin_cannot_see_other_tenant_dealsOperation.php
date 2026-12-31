<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_admin_cannot_see_other_tenant_dealsOperation
{
    public function test_admin_cannot_see_other_tenant_deals(): void
    {
        $leadA = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenant->id, 'agent_id' => $this->adminUser->id, 'first_name' => 'TenantADeal', 'last_name' => 'Owner']);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id, 'first_name' => 'TenantBDeal', 'last_name' => 'Owner']);
        \App\Models\Deal::factory()->create(['tenant_id' => $this->tenant->id, 'lead_id' => $leadA->id, 'agent_id' => $this->adminUser->id]);
        \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $this->actingAs($this->adminUser);
        $response = $this->get('/pipeline');
        $response->assertStatus(200);
        $response->assertSee('TenantADeal');
        $response->assertDontSee('TenantBDeal');
    }
}
