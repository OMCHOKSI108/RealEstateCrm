<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_admin_can_delete_open_houseOperation
{
    public function test_admin_can_delete_open_house(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $oh = \App\Models\OpenHouse::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $response = $this->delete("/open-houses/{$oh->id}");
        $response->assertRedirect('/open-houses');
        $this->assertDatabaseMissing('open_houses', ['id' => $oh->id]);
    }
}
