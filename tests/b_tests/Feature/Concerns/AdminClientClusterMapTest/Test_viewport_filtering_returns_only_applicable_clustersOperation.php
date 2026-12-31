<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_viewport_filtering_returns_only_applicable_clustersOperation
{
    /**
     * 8. Viewport filtering returns only applicable geographic clusters.
     */
    public function test_viewport_filtering_returns_only_applicable_clusters(): void
    {
        $this->actingAsAdmin();
        // Texas lead
        $this->createLead(['latitude' => 32.7767, 'longitude' => -96.797]);
        // New York lead
        $this->createLead(['latitude' => 40.7128, 'longitude' => -74.006]);
        // Bbox covering only Texas area
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?bbox=-105,25,-90,37&zoom=5');
        $response->assertStatus(200);
        $this->assertEquals(2, $response->json('data.summary.totalMatchingClients'));
        $this->assertEquals(2, $response->json('data.summary.clientsWithCoordinates'));
        $this->assertEquals(1, $response->json('data.summary.returnedClusterCount'));
        $clusters = $response->json('data.clusters');
        $this->assertCount(1, $clusters);
        $this->assertEquals(32.7767, round($clusters[0]['latitude'], 4));
    }
}
