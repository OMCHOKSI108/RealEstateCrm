<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_admin_can_view_create_showing_formOperation
{
    public function test_admin_can_view_create_showing_form(): void
    {
        $this->reAdmin();
        $response = $this->get('/showings/create');
        $response->assertStatus(200);
    }
}
