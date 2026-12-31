<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_matches_persisted_to_databaseOperation
{
    public function test_matches_persisted_to_database(): void
    {
        $deal = $this->setupDealWithProperty(['zip_code' => '33101', 'property_type' => 'single_family', 'state' => 'FL'], ['contract_price' => 150000]);
        $buyer = \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_zip_codes' => ['33101'], 'preferred_property_types' => ['single_family'], 'preferred_states' => ['FL'], 'max_purchase_price' => 200000]);
        $this->service->matchForDeal($deal);
        $this->assertDatabaseHas('deal_buyer_matches', ['deal_id' => $deal->id, 'buyer_id' => $buyer->id, 'match_score' => 90]);
    }
}
