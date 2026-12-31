<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_unauthenticated_requests_are_rejectedOperation
{
    /**
     * 2. Unauthenticated and unauthorized requests are rejected.
     */
    public function test_unauthenticated_requests_are_rejected(): void
    {
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters');
        $response->assertStatus(401);
    }
}
