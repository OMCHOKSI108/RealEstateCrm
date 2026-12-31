<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_showing_creates_activity_on_leadOperation
{
    public function test_showing_creates_activity_on_lead(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $lead = $this->createLead();
        $this->post('/showings', ['property_id' => $property->id, 'lead_id' => $lead->id, 'showing_date' => '2026-04-15', 'showing_time' => '10:00']);
        $this->assertDatabaseHas('activities', ['lead_id' => $lead->id, 'type' => 'meeting', 'subject' => 'Showing scheduled']);
    }
}
