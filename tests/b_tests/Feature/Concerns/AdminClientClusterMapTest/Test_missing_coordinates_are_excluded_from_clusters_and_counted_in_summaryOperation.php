<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_missing_coordinates_are_excluded_from_clusters_and_counted_in_summaryOperation
{
    /**
     * 5. Missing or invalid coordinates are handled correctly.
     */
    public function test_missing_coordinates_are_excluded_from_clusters_and_counted_in_summary(): void
    {
        $this->actingAsAdmin();
        $this->createLead(['latitude' => 33.749, 'longitude' => -84.38800000000001]);
        $this->createLead(['latitude' => null, 'longitude' => null]);
        $this->createLead(['latitude' => 33.75, 'longitude' => null]);
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=5');
        $response->assertStatus(200);
        $this->assertEquals(3, $response->json('data.summary.totalMatchingClients'));
        $this->assertEquals(1, $response->json('data.summary.clientsWithCoordinates'));
        $this->assertEquals(2, $response->json('data.summary.clientsWithoutCoordinates'));
        $clusters = $response->json('data.clusters');
        $this->assertCount(1, $clusters);
        $this->assertEquals(1, $clusters[0]['clientCount']);
        $this->assertEquals(33.749, round($clusters[0]['latitude'], 3));
    }
}
