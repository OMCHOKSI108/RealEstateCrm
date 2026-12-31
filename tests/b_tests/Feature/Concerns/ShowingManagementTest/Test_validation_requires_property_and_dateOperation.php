<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_validation_requires_property_and_dateOperation
{
    public function test_validation_requires_property_and_date(): void
    {
        $this->reAdmin();
        $response = $this->post('/showings', []);
        $response->assertSessionHasErrors(['property_id', 'showing_date', 'showing_time']);
    }
}
