<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_admin_can_create_open_houseOperation
{
    public function test_admin_can_create_open_house(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $response = $this->post('/open-houses', ['property_id' => $property->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00', 'description' => 'Spring open house event']);
        $response->assertRedirect();
        $this->assertDatabaseHas('open_houses', ['tenant_id' => $this->tenant->id, 'property_id' => $property->id]);
    }
}
