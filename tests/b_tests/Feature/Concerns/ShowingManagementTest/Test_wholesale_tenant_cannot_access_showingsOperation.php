<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait Test_wholesale_tenant_cannot_access_showingsOperation
{
    public function test_wholesale_tenant_cannot_access_showings(): void
    {
        $this->actingAsAdmin(['business_mode' => 'wholesale']);
        $response = $this->get('/showings');
        $response->assertStatus(404);
    }
}
