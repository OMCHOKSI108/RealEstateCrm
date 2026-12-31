<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_update_showing_status_and_feedback_cross_tenantOperation
{
    public function test_cannot_update_showing_status_and_feedback_cross_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        $showingB = \App\Models\Showing::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'status' => 'scheduled', 'feedback' => null, 'outcome' => null]);
        $this->actingAs($this->adminUser);
        $propertyA = $this->createProperty();
        // Try to update via AJAX (the controller supports both JSON and redirect)
        $response = $this->putJson("/showings/{$showingB->id}", ['property_id' => $propertyA->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'status' => 'completed', 'feedback' => 'Great showing, buyer very interested', 'outcome' => 'made_offer']);
        $response->assertStatus(404);
        $fresh = $showingB->fresh();
        $this->assertEquals('scheduled', $fresh->status);
        $this->assertNull($fresh->feedback);
        $this->assertNull($fresh->outcome);
    }
}
