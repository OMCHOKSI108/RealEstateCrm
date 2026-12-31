<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_non_admin_users_are_forbiddenOperation
{
    public function test_non_admin_users_are_forbidden(): void
    {
        $this->actingAsRole('agent');
        $response = $this->getJson('/api/v1/admin/analytics/client-map/clusters');
        $response->assertStatus(403);
        $viewResponse = $this->get('/admin/client-map');
        $viewResponse->assertStatus(403);
    }
}
