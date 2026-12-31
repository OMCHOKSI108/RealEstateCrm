<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_offer_scoped_query_excludes_other_tenantOperation
{
    public function test_offer_scoped_query_excludes_other_tenant(): void
    {
        $dealA = $this->createDeal();
        \App\Models\DealOffer::create(['tenant_id' => $this->tenant->id, 'deal_id' => $dealA->id, 'buyer_name' => 'Tenant A Buyer', 'offer_price' => 150000, 'status' => 'pending']);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        \App\Models\DealOffer::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'buyer_name' => 'Tenant B Buyer', 'offer_price' => 350000, 'status' => 'pending']);
        $this->actingAs($this->adminUser);
        $offers = \App\Models\DealOffer::all();
        $this->assertCount(1, $offers);
        $this->assertEquals('Tenant A Buyer', $offers->first()->buyer_name);
    }
}
