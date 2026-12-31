<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_remove_attendee_from_other_tenant_open_houseOperation
{
    public function test_cannot_remove_attendee_from_other_tenant_open_house(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        $ohB = \App\Models\OpenHouse::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $attendeeB = \App\Models\OpenHouseAttendee::create(['tenant_id' => $this->tenantB->id, 'open_house_id' => $ohB->id, 'first_name' => 'Legit', 'last_name' => 'Attendee', 'email' => 'legit@company-b.com']);
        $this->actingAs($this->adminUser);
        $response = $this->deleteJson("/open-house-attendees/{$attendeeB->id}");
        $response->assertStatus(404);
        $this->assertNotNull(\App\Models\OpenHouseAttendee::withoutGlobalScopes()->find($attendeeB->id));
    }
}
