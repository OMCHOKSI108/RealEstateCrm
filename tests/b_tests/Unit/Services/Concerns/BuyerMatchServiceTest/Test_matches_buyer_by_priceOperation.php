<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_matches_buyer_by_priceOperation
{
    public function test_matches_buyer_by_price(): void
    {
        $deal = $this->setupDealWithProperty(['zip_code' => '00000', 'property_type' => 'land', 'state' => 'XX'], ['contract_price' => 150000]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'max_purchase_price' => 200000, 'preferred_zip_codes' => ['99999'], 'preferred_property_types' => ['commercial'], 'preferred_states' => ['YY']]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(1, $matches);
        $this->assertEquals(20, $matches->first()['score']);
    }
}
