<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_status_and_assigned_user_filtersOperation
{
    /**
     * 9. Status and assigned-user filters produce correct counts.
     */
    public function test_status_and_assigned_user_filters(): void
    {
        $this->actingAsAdmin();
        $agent = $this->createUserWithRole('agent');
        $this->createLead(['agent_id' => $this->adminUser->id, 'status' => 'new', 'latitude' => 25.7617, 'longitude' => -80.1918]);
        $this->createLead(['agent_id' => $agent->id, 'status' => 'closed_won', 'latitude' => 25.762, 'longitude' => -80.19199999999999]);
        // Filter by status=new
        $statusResp = $this->getJson('/api/v1/admin/analytics/client-map/clusters?status=new');
        $statusResp->assertStatus(200);
        $this->assertEquals(1, $statusResp->json('data.summary.totalMatchingClients'));
        $this->assertEquals(1, $statusResp->json('data.summary.returnedClusterCount'));
        // Filter by assigned agent
        $agentResp = $this->getJson("/api/v1/admin/analytics/client-map/clusters?assignedUserId={$agent->id}");
        $agentResp->assertStatus(200);
        $this->assertEquals(1, $agentResp->json('data.summary.totalMatchingClients'));
        $this->assertEquals($agent->id, $agentResp->json('data.meta.filtersApplied.assignedUserId'));
    }
}
