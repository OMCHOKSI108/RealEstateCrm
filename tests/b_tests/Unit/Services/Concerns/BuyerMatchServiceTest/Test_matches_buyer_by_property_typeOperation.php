<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_matches_buyer_by_property_typeOperation
{
    public function test_matches_buyer_by_property_type(): void
    {
        $deal = $this->setupDealWithProperty(['property_type' => 'single_family', 'zip_code' => '00000', 'state' => 'XX'], ['contract_price' => 999999]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_property_types' => ['single_family'], 'preferred_zip_codes' => ['99999'], 'preferred_states' => ['YY'], 'max_purchase_price' => 100000]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(1, $matches);
        $this->assertEquals(25, $matches->first()['score']);
    }
}
