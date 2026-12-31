<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_delete_lead_from_other_tenantOperation
{
    public function test_cannot_delete_lead_from_other_tenant(): void
    {
        $otherLead = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $this->actingAs($this->adminUser);
        $response = $this->delete("/leads/{$otherLead->id}");
        $response->assertStatus(404);
    }
}
