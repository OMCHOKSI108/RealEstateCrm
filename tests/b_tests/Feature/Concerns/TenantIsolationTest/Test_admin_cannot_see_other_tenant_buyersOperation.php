<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_admin_cannot_see_other_tenant_buyersOperation
{
    public function test_admin_cannot_see_other_tenant_buyers(): void
    {
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'first_name' => 'BuyerA']);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenantB->id, 'first_name' => 'BuyerB']);
        $this->actingAs($this->adminUser);
        $response = $this->get('/buyers');
        $response->assertStatus(200);
        $response->assertSee('BuyerA');
        $response->assertDontSee('BuyerB');
    }
}
