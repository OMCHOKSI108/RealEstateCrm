<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_update_lead_from_other_tenantOperation
{
    public function test_cannot_update_lead_from_other_tenant(): void
    {
        $otherLead = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $this->actingAs($this->adminUser);
        $response = $this->put("/leads/{$otherLead->id}", ['first_name' => 'Hacked', 'last_name' => 'Name', 'lead_source' => 'website', 'status' => 'new', 'temperature' => 'cold']);
        $response->assertStatus(404);
        $this->assertNotEquals('Hacked', $otherLead->fresh()->first_name);
    }
}
