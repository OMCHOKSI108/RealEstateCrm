<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_perfect_match_scores_ninetyOperation
{
    public function test_perfect_match_scores_ninety(): void
    {
        $deal = $this->setupDealWithProperty(['zip_code' => '33101', 'property_type' => 'single_family', 'state' => 'FL'], ['contract_price' => 150000]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_zip_codes' => ['33101'], 'preferred_property_types' => ['single_family'], 'preferred_states' => ['FL'], 'max_purchase_price' => 200000]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(1, $matches);
        $this->assertEquals(90, $matches->first()['score']);
    }
}
