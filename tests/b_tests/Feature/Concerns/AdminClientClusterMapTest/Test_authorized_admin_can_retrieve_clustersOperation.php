<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_authorized_admin_can_retrieve_clustersOperation
{
    /**
     * 1. Authorized admin can retrieve clusters.
     */
    public function test_authorized_admin_can_retrieve_clusters(): void
    {
        $this->actingAsAdmin();
        $this->createLead(['latitude' => 32.7767, 'longitude' => -96.797]);
        $this->createLead(['latitude' => 32.7555, 'longitude' => -97.3308]);
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=4');
        $response->assertStatus(200)->assertJsonStructure(['data' => ['clusters' => ['*' => ['id', 'latitude', 'longitude', 'clientCount', 'bounds' => ['south', 'west', 'north', 'east']]], 'summary' => ['totalMatchingClients', 'clientsWithCoordinates', 'clientsWithoutCoordinates', 'returnedClusterCount'], 'meta' => ['zoom', 'filtersApplied', 'hasMore']]]);
        $this->assertGreaterThanOrEqual(1, count($response->json('data.clusters')));
        $this->assertEquals(2, $response->json('data.summary.totalMatchingClients'));
        $this->assertEquals(2, $response->json('data.summary.clientsWithCoordinates'));
        $this->assertEquals(0, $response->json('data.summary.clientsWithoutCoordinates'));
    }
}
