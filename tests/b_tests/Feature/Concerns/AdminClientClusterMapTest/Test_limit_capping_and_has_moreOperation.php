<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_limit_capping_and_has_moreOperation
{
    /**
     * 11. Limit capping is applied appropriately.
     */
    public function test_limit_capping_and_has_more(): void
    {
        $this->actingAsAdmin();
        // 3 distant leads that will form 3 separate clusters
        $this->createLead(['latitude' => 10.0, 'longitude' => 10.0]);
        $this->createLead(['latitude' => 40.0, 'longitude' => 40.0]);
        $this->createLead(['latitude' => 70.0, 'longitude' => 70.0]);
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=5&limit=2');
        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data.clusters'));
        $this->assertTrue($response->json('data.meta.hasMore'));
    }
}
