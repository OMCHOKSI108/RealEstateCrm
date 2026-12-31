<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_remove_attendee_decrements_countOperation
{
    public function test_remove_attendee_decrements_count(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $oh = \App\Models\OpenHouse::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00', 'attendee_count' => 1]);
        $attendee = \App\Models\OpenHouseAttendee::create(['tenant_id' => $this->tenant->id, 'open_house_id' => $oh->id, 'first_name' => 'Test', 'last_name' => 'Person']);
        $response = $this->deleteJson("/open-house-attendees/{$attendee->id}");
        $response->assertJson(['success' => true]);
        $this->assertEquals(0, $oh->fresh()->attendee_count);
        $this->assertDatabaseMissing('open_house_attendees', ['id' => $attendee->id]);
    }
}
