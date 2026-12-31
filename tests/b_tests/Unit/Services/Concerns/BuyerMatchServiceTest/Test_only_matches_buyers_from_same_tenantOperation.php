<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_only_matches_buyers_from_same_tenantOperation
{
    public function test_only_matches_buyers_from_same_tenant(): void
    {
        $otherTenant = \App\Models\Tenant::create(['name' => 'Other Company', 'slug' => 'other-company', 'email' => 'other@test.com', 'status' => 'active']);
        $deal = $this->setupDealWithProperty(['zip_code' => '33101', 'property_type' => 'single_family', 'state' => 'FL'], ['contract_price' => 150000]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $otherTenant->id, 'preferred_zip_codes' => ['33101'], 'preferred_property_types' => ['single_family'], 'preferred_states' => ['FL'], 'max_purchase_price' => 200000]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(0, $matches);
    }
}
