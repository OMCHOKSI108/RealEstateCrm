<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_validation_requires_property_and_dateOperation
{
    public function test_validation_requires_property_and_date(): void
    {
        $this->reAdmin();
        $response = $this->post('/open-houses', []);
        $response->assertSessionHasErrors(['property_id', 'event_date', 'start_time', 'end_time']);
    }
}
