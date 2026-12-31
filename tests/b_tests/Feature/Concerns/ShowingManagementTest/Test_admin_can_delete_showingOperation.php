<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_admin_can_delete_showingOperation
{
    public function test_admin_can_delete_showing(): void
    {
        $this->reAdmin();
        $property = $this->createProperty();
        $showing = \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00']);
        $response = $this->delete("/showings/{$showing->id}");
        $response->assertRedirect('/showings');
        $this->assertDatabaseMissing('showings', ['id' => $showing->id]);
    }
}
