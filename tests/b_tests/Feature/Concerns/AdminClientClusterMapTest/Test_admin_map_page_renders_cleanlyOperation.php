<?php

namespace Tests\Feature\Concerns\AdminClientClusterMapTest;

trait Test_admin_map_page_renders_cleanlyOperation
{
    /**
     * 13. Existing CRM functionality remains unaffected and admin map page renders.
     */
    public function test_admin_map_page_renders_cleanly(): void
    {
        $this->actingAsAdmin();
        $response = $this->get('/admin/client-map');
        $response->assertStatus(200)->assertSee('Client Cluster Map')->assertSee('cluster-map')->assertSee('OpenStreetMap');
    }
}
