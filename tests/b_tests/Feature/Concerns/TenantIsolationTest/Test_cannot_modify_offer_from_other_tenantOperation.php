<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_modify_offer_from_other_tenantOperation
{
    public function test_cannot_modify_offer_from_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $offerB = \App\Models\DealOffer::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'buyer_name' => 'Other Tenant Buyer', 'offer_price' => 300000, 'status' => 'pending']);
        $this->actingAs($this->adminUser);
        $response = $this->patchJson("/offers/{$offerB->id}", ['status' => 'accepted']);
        $response->assertStatus(404);
        $this->assertEquals('pending', $offerB->fresh()->status);
    }
}
