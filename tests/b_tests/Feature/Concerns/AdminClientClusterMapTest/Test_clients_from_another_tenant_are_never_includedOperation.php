<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_clients_from_another_tenant_are_never_includedOperation
{
    /**
     * 3. Clients from another tenant are never included.
     */
    public function test_clients_from_another_tenant_are_never_included(): void
    {
        $this->actingAsAdmin();
        // 3 leads for Tenant A
        $this->createLead(['latitude' => 32.7767, 'longitude' => -96.797]);
        $this->createLead(['latitude' => 32.7768, 'longitude' => -96.7971]);
        $this->createLead(['latitude' => 32.7769, 'longitude' => -96.7972]);
        // Create Tenant B with its own leads at the same location
        $tenantB = \App\Models\Tenant::create(['name' => 'Competitor Corp', 'slug' => 'competitor-corp', 'email' => 'admin@competitor.com', 'status' => 'active']);
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        $adminB = \App\Models\User::factory()->create(['tenant_id' => $tenantB->id, 'role_id' => $adminRole->id]);
        \App\Models\Lead::withoutGlobalScopes()->create(['tenant_id' => $tenantB->id, 'agent_id' => $adminB->id, 'first_name' => 'Rival', 'last_name' => 'Client', 'status' => 'new', 'lead_source' => 'website', 'temperature' => 'warm', 'latitude' => 32.7767, 'longitude' => -96.797]);
        // Admin A queries clusters
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=10');
        $response->assertStatus(200);
        $this->assertEquals(3, $response->json('data.summary.totalMatchingClients'));
        $this->assertEquals(3, $response->json('data.summary.clientsWithCoordinates'));
        $totalClientsInClusters = array_sum(array_column($response->json('data.clusters'), 'clientCount'));
        $this->assertEquals(3, $totalClientsInClusters);
    }
}
