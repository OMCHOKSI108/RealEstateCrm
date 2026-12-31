<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_antimeridian_crossing_bounding_boxOperation
{
    /**
     * 12. Antimeridian-crossing bounding boxes are handled correctly.
     */
    public function test_antimeridian_crossing_bounding_box(): void
    {
        $this->actingAsAdmin();
        // Fiji / Pacific (lng: 178.0)
        $this->createLead(['latitude' => -18.0, 'longitude' => 178.0]);
        // Samoa (lng: -172.0)
        $this->createLead(['latitude' => -14.0, 'longitude' => -172.0]);
        // Africa (lng: 20.0, outside Pacific antimeridian)
        $this->createLead(['latitude' => 0.0, 'longitude' => 20.0]);
        // Antimeridian crossing bbox: west: 170, south: -25, east: -160, north: 0
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?bbox=170,-25,-160,0&zoom=3');
        $response->assertStatus(200);
        $this->assertEquals(3, $response->json('data.summary.totalMatchingClients'));
        $clusters = $response->json('data.clusters');
        $this->assertCount(2, $clusters);
        $longitudes = array_column($clusters, 'longitude');
        foreach ($longitudes as $lon) {
            $this->assertTrue($lon >= 170 || $lon <= -160, "Longitude {$lon} should be within the antimeridian bbox");
        }
    }
}
