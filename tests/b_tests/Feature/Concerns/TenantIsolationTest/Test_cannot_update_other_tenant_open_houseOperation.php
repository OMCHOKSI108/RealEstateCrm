<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_update_other_tenant_open_houseOperation
{
    public function test_cannot_update_other_tenant_open_house(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        $ohB = \App\Models\OpenHouse::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00', 'status' => 'scheduled']);
        $this->actingAs($this->adminUser);
        $response = $this->put("/open-houses/{$ohB->id}", ['property_id' => $propertyB->id, 'event_date' => '2026-05-01', 'start_time' => '10:00', 'end_time' => '14:00', 'status' => 'cancelled']);
        $response->assertStatus(404);
        $this->assertEquals('scheduled', $ohB->fresh()->status);
    }
}
