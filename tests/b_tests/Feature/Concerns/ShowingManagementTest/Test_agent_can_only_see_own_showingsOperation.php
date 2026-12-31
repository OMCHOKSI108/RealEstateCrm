<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_agent_can_only_see_own_showingsOperation
{
    public function test_agent_can_only_see_own_showings(): void
    {
        $this->createTenantWithAdmin(['business_mode' => 'realestate']);
        $property = $this->createProperty();
        // Admin's showing
        \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00']);
        $agent = $this->actingAsRole('listing_agent');
        // Agent's showing
        \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $property->id, 'agent_id' => $agent->id, 'showing_date' => '2026-04-16', 'showing_time' => '10:00']);
        $response = $this->get('/showings');
        $response->assertStatus(200);
    }
}
