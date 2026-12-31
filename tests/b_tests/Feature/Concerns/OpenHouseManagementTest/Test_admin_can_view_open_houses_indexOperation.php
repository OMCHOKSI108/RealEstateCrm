<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_admin_can_view_open_houses_indexOperation
{
    public function test_admin_can_view_open_houses_index(): void
    {
        $this->reAdmin();
        $response = $this->get('/open-houses');
        $response->assertStatus(200);
    }
}
