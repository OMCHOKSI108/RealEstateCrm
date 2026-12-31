<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_admin_can_view_showings_indexOperation
{
    public function test_admin_can_view_showings_index(): void
    {
        $this->reAdmin();
        $response = $this->get('/showings');
        $response->assertStatus(200);
    }
}
