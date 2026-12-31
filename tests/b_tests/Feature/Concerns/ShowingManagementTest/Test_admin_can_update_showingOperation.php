<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_admin_can_update_showingOperation
{
    public function test_admin_can_update_showing(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $showing = \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00', 'status' => 'scheduled']);
        $response = $this->put("/showings/{$showing->id}", ['property_id' => $property->id, 'showing_date' => '2026-04-16', 'showing_time' => '15:00', 'status' => 'completed', 'feedback' => 'Client loved the kitchen.', 'outcome' => 'interested']);
        $response->assertRedirect();
        $this->assertEquals('completed', $showing->fresh()->status);
        $this->assertEquals('interested', $showing->fresh()->outcome);
    }
}
