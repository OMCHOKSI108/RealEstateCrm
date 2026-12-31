<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_add_attendee_matches_existing_lead_by_emailOperation
{
    public function test_add_attendee_matches_existing_lead_by_email(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $existingLead = $this->createLead(['first_name' => 'Existing', 'last_name' => 'Client', 'email' => 'existing@example.com']);
        $oh = \App\Models\OpenHouse::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $response = $this->postJson("/open-houses/{$oh->id}/attendees", ['first_name' => 'Existing', 'last_name' => 'Client', 'email' => 'existing@example.com']);
        $response->assertJson(['success' => true]);
        // Should link to existing lead, not create a new one
        $attendee = \App\Models\OpenHouseAttendee::where('open_house_id', $oh->id)->first();
        $this->assertEquals($existingLead->id, $attendee->lead_id);
        // Only one lead with this email should exist
        $this->assertEquals(1, \App\Models\Lead::where('email', 'existing@example.com')->count());
    }
}
