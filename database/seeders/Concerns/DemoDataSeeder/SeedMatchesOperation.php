<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedMatchesOperation
{
    private function seedMatches($tenantId, $faker, $tenant, $buyer)
    {
        // ── Deal-Buyer matches ──
        $matchStage = \App\Services\BusinessModeService::getBuyerMatchTriggerStage($tenant);
        $dispositionDeals = \App\Models\Deal::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('stage', $matchStage)->get();
        $allBuyers = \App\Models\Buyer::withoutGlobalScopes()->where('tenant_id', $tenantId)->get();
        foreach ($dispositionDeals as $deal) {
            if ($allBuyers->isEmpty()) {
                break;
            }
            $matchCount = min(rand(3, 5), $allBuyers->count());
            $matchedBuyers = $allBuyers->random($matchCount);
            foreach ($matchedBuyers as $buyer) {
                $matchCreated = $faker->dateTimeBetween($deal->created_at, now());
                \App\Models\DealBuyerMatch::create(['deal_id' => $deal->id, 'buyer_id' => $buyer->id, 'match_score' => rand(25, 95), \App\Support\Constants::ENUM_STATUS => $faker->randomElement([\App\Support\Constants::ENUM_PENDING, \App\Support\Constants::ENUM_CONTACTED, \App\Support\Constants::ENUM_INTERESTED, \App\Support\Constants::ENUM_PASSED]), 'notified_at' => $faker->optional(0.6)->dateTimeBetween($matchCreated, now()), 'responded_at' => $faker->optional(0.3)->dateTimeBetween($matchCreated, now())]);
            }
        }
        return [$tenantId ?? null, $deal ?? null, $faker ?? null];
    }
}
