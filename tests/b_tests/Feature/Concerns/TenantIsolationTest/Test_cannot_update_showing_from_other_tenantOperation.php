<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_update_showing_from_other_tenantOperation
{
    // --- Showing cross-tenant isolation (deeper) ---
    public function test_cannot_update_showing_from_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        $showingB = \App\Models\Showing::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'status' => 'scheduled']);
        $this->actingAs($this->adminUser);
        // Create a property in tenant A to use as the property_id in the update payload
        $propertyA = $this->createProperty();
        $response = $this->put("/showings/{$showingB->id}", ['property_id' => $propertyA->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'status' => 'completed', 'feedback' => 'Injected feedback from tenant A']);
        $response->assertStatus(404);
        $this->assertEquals('scheduled', $showingB->fresh()->status);
        $this->assertNull($showingB->fresh()->feedback);
    }
}
