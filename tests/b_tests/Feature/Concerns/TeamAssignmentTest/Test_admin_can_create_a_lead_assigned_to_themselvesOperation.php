<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_admin_can_create_a_lead_assigned_to_themselvesOperation
{
    public function test_admin_can_create_a_lead_assigned_to_themselves(): void
    {
        $this->actingAsAdmin();
        $response = $this->post('/leads', ['agent_id' => $this->adminUser->id, 'first_name' => 'Dana', 'last_name' => 'Whitfield', 'lead_source' => 'referral', 'status' => 'new', 'temperature' => 'warm']);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('leads', ['first_name' => 'Dana', 'agent_id' => $this->adminUser->id]);
    }
}
