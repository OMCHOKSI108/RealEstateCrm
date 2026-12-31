<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait Test_wholesale_tenant_cannot_access_open_housesOperation
{
    public function test_wholesale_tenant_cannot_access_open_houses(): void
    {
        $this->actingAsAdmin(['business_mode' => 'wholesale']);
        $response = $this->get('/open-houses');
        $response->assertStatus(404);
    }
}
