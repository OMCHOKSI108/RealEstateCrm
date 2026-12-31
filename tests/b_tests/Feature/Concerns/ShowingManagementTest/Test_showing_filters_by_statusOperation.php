<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_showing_filters_by_statusOperation
{
    public function test_showing_filters_by_status(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'status' => 'completed']);
        \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-16', 'showing_time' => '10:00', 'status' => 'scheduled']);
        $response = $this->get('/showings?status=completed');
        $response->assertStatus(200);
    }
}
