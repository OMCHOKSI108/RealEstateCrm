<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedBuyersOperation
{
    private function seedBuyers($tenantId, $faker, $i)
    {
        // ── Create 35 buyers with verification & transaction data ──
        $streetNames = ['Oak', 'Elm', 'Pine', 'Maple', 'Cedar', 'Birch', 'Walnut', 'Peach', 'Cherry', 'Magnolia'];
        $streetTypes = ['St', 'Ave', 'Blvd', 'Dr', 'Ln', 'Ct', 'Way', 'Pl'];
        $cities = ['Dallas, TX', 'Houston, TX', 'Austin, TX', 'Fort Worth, TX', 'Tampa, FL', 'Orlando, FL', 'Phoenix, AZ', 'Atlanta, GA'];
        for ($i = 0; $i < 35; $i++) {
            $buyerCreated = $faker->dateTimeBetween(now()->subMonths(6), now());
            $buyer = \App\Models\Buyer::factory()->create(['tenant_id' => $tenantId, 'created_at' => $buyerCreated, 'updated_at' => $buyerCreated]);
            // ~60% of buyers get POF verified
            if ($faker->boolean(60)) {
                $buyer->pof_verified = true;
                $buyer->pof_amount = $faker->numberBetween(50000, 500000);
                $buyer->pof_verified_at = $faker->dateTimeBetween($buyerCreated, now());
                $buyer->save();
            }
            // ~70% of buyers get 1-8 transactions
            if ($faker->boolean(70)) {
                $txnCount = $faker->numberBetween(1, 8);
                for ($t = 0; $t < $txnCount; $t++) {
                    $closeDate = $faker->dateTimeBetween(\Carbon\Carbon::parse($buyerCreated)->subMonths(12), now());
                    $daysToClose = $faker->numberBetween(7, 90);
                    \App\Models\BuyerTransaction::create(['tenant_id' => $tenantId, 'buyer_id' => $buyer->id, 'property_address' => $faker->numberBetween(100, 9999) . ' ' . $faker->randomElement($streetNames) . ' ' . $faker->randomElement($streetTypes) . ', ' . $faker->randomElement($cities), 'purchase_price' => $faker->numberBetween(40000, 350000), 'close_date' => $closeDate, 'days_to_close' => $daysToClose]);
                }
            }
            // Recalculate score from transactions + POF
            \App\Services\BuyerScoreService::recalculate($buyer);
        }
        return [$faker ?? null, $buyer ?? null, $tenantId ?? null];
    }
}
