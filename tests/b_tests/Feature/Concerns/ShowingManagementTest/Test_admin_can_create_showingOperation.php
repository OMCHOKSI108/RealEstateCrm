<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_admin_can_create_showingOperation
{
    public function test_admin_can_create_showing(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $lead = $this->createLead();
        $response = $this->post('/showings', ['property_id' => $property->id, 'lead_id' => $lead->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'duration_minutes' => 30, 'notes' => 'First showing']);
        $response->assertRedirect();
        $this->assertDatabaseHas('showings', ['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'lead_id' => $lead->id]);
    }
}
