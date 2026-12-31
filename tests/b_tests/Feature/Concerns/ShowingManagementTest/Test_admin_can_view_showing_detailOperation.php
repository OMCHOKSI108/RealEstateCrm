<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_admin_can_view_showing_detailOperation
{
    public function test_admin_can_view_showing_detail(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $showing = \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00']);
        $response = $this->get("/showings/{$showing->id}");
        $response->assertStatus(200);
    }
}
