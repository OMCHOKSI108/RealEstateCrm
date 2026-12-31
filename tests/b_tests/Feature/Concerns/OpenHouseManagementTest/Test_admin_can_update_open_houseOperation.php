<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_admin_can_update_open_houseOperation
{
    public function test_admin_can_update_open_house(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $oh = \App\Models\OpenHouse::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $response = $this->put("/open-houses/{$oh->id}", ['property_id' => $property->id, 'event_date' => '2026-04-21', 'start_time' => '10:00', 'end_time' => '14:00', 'status' => 'completed']);
        $response->assertRedirect();
        $this->assertEquals('2026-04-21', $oh->fresh()->event_date->format('Y-m-d'));
    }
}
