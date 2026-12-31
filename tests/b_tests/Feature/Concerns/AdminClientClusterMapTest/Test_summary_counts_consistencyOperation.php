<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_summary_counts_consistencyOperation
{
    /**
     * 10. Summary counts match the filtered eligible dataset.
     */
    public function test_summary_counts_consistency(): void
    {
        $this->actingAsAdmin();
        $this->createLead(['latitude' => 34.0522, 'longitude' => -118.2437]);
        $this->createLead(['latitude' => 34.0525, 'longitude' => -118.244]);
        $this->createLead(['latitude' => null, 'longitude' => null]);
        $this->createLead(['latitude' => null, 'longitude' => null]);
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters?zoom=6');
        $response->assertStatus(200);
        $summary = $response->json('data.summary');
        $this->assertEquals(4, $summary['totalMatchingClients']);
        $this->assertEquals(2, $summary['clientsWithCoordinates']);
        $this->assertEquals(2, $summary['clientsWithoutCoordinates']);
        $this->assertEquals($summary['totalMatchingClients'], $summary['clientsWithCoordinates'] + $summary['clientsWithoutCoordinates']);
    }
}
