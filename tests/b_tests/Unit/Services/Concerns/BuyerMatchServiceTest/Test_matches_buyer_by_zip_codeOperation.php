<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_matches_buyer_by_zip_codeOperation
{
    public function test_matches_buyer_by_zip_code(): void
    {
        $deal = $this->setupDealWithProperty(['zip_code' => '33101', 'property_type' => 'commercial', 'state' => 'XX'], ['contract_price' => 999999]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_zip_codes' => ['33101'], 'preferred_property_types' => ['land'], 'preferred_states' => ['YY'], 'max_purchase_price' => 100000]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(1, $matches);
        $this->assertEquals(30, $matches->first()['score']);
    }
}
