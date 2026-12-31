<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_empty_datasets_return_valid_empty_resultsOperation
{
    /**
     * 6. Empty datasets return valid empty results.
     */
    public function test_empty_datasets_return_valid_empty_results(): void
    {
        $this->actingAsAdmin();
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters');
        $response->assertStatus(200)->assertJson(['data' => ['clusters' => [], 'summary' => ['totalMatchingClients' => 0, 'clientsWithCoordinates' => 0, 'clientsWithoutCoordinates' => 0, 'returnedClusterCount' => 0], 'meta' => ['hasMore' => false]]]);
    }
}
