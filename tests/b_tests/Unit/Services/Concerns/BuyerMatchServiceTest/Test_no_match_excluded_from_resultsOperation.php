<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_no_match_excluded_from_resultsOperation
{
    public function test_no_match_excluded_from_results(): void
    {
        $deal = $this->setupDealWithProperty(['zip_code' => '00000', 'property_type' => 'land', 'state' => 'XX'], ['contract_price' => 999999]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_zip_codes' => ['99999'], 'preferred_property_types' => ['commercial'], 'preferred_states' => ['YY'], 'max_purchase_price' => 100000]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(0, $matches);
    }
}
