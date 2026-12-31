<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_add_attendee_creates_new_leadOperation
{
    public function test_add_attendee_creates_new_lead(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $oh = \App\Models\OpenHouse::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $response = $this->postJson("/open-houses/{$oh->id}/attendees", ['first_name' => 'Jane', 'last_name' => 'Walker', 'email' => 'jane.walker@example.com', 'phone' => '555-1234']);
        $response->assertJson(['success' => true]);
        // Lead should be auto-created with source 'open_house'
        $this->assertDatabaseHas('leads', ['tenant_id' => $this->tenant->id, 'first_name' => 'Jane', 'last_name' => 'Walker', 'email' => 'jane.walker@example.com', 'lead_source' => 'open_house']);
        // Attendee count should increment
        $this->assertEquals(1, $oh->fresh()->attendee_count);
    }
}
