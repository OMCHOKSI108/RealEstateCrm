<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait Test_results_sorted_by_score_descendingOperation
{
    public function test_results_sorted_by_score_descending(): void
    {
        $deal = $this->setupDealWithProperty(['zip_code' => '33101', 'property_type' => 'single_family', 'state' => 'FL'], ['contract_price' => 150000]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_zip_codes' => ['33101'], 'preferred_property_types' => ['single_family'], 'preferred_states' => ['FL'], 'max_purchase_price' => 200000]);
        \App\Models\Buyer::factory()->create(['tenant_id' => $this->tenant->id, 'preferred_zip_codes' => ['33101'], 'preferred_property_types' => ['commercial'], 'preferred_states' => ['TX'], 'max_purchase_price' => 100000]);
        $matches = $this->service->matchForDeal($deal);
        $this->assertCount(2, $matches);
        $this->assertGreaterThan($matches->last()['score'], $matches->first()['score']);
    }
}
