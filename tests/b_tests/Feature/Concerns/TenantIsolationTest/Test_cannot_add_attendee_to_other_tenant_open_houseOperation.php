<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_add_attendee_to_other_tenant_open_houseOperation
{
    // --- Open House Attendee cross-tenant isolation ---
    public function test_cannot_add_attendee_to_other_tenant_open_house(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        $ohB = \App\Models\OpenHouse::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $this->actingAs($this->adminUser);
        $response = $this->postJson("/open-houses/{$ohB->id}/attendees", ['first_name' => 'Injected', 'last_name' => 'Attendee', 'email' => 'injected@example.com']);
        $response->assertStatus(404);
        $this->assertEquals(0, \App\Models\OpenHouseAttendee::withoutGlobalScopes()->where('open_house_id', $ohB->id)->count());
    }
}
