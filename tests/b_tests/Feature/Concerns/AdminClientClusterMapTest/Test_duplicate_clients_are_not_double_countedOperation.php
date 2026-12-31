<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_duplicate_clients_are_not_double_countedOperation
{
    /**
     * 4. Duplicate clients are not double-counted.
     */
    public function test_duplicate_clients_are_not_double_counted(): void
    {
        $this->actingAsAdmin();
        $this->createLead(['latitude' => 30.2672, 'longitude' => -97.7431]);
        $this->createLead(['latitude' => 30.2672, 'longitude' => -97.7431]);
        $this->createLead(['latitude' => 30.2672, 'longitude' => -97.7431]);
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=6');
        $response->assertStatus(200);
        $totalClientsInClusters = array_sum(array_column($response->json('data.clusters'), 'clientCount'));
        $this->assertEquals(3, $totalClientsInClusters);
        $this->assertEquals(3, $response->json('data.summary.clientsWithCoordinates'));
    }
}
