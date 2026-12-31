<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedDealsOperation
{
    private function seedDeals($tenantId, $faker, $tenant, $isRealEstate, $allLeads, $i, $lead)
    {
        // ── Create 100 deals from the leads ──
        $dealStages = array_keys(\App\Services\BusinessModeService::getStages($tenant));
        $dealCount = min(100, count($allLeads));
        for ($i = 0; $i < $dealCount; $i++) {
            $lead = $allLeads[$i];
            $dealCreated = $faker->dateTimeBetween(\Carbon\Carbon::parse($lead->created_at)->addDays(rand(1, 10)), min(\Carbon\Carbon::parse($lead->created_at)->addDays(45), now()));
            $stageChanged = $faker->dateTimeBetween($dealCreated, min(\Carbon\Carbon::parse($dealCreated)->addDays(30), now()));
            // Ensure recent deals include closed_won this month so dashboard KPIs show active monthly revenue
            if ($i >= $dealCount - 8) {
                $stage = \App\Support\Constants::ENUM_CLOSED_WON;
                $dealCreated = $faker->dateTimeBetween(now()->startOfMonth(), now());
                $stageChanged = $faker->dateTimeBetween($dealCreated, now());
            } else {
                $stage = $faker->randomElement($dealStages);
            }
            $dealData = ['tenant_id' => $tenantId, 'lead_id' => $lead->id, 'agent_id' => $lead->agent_id, 'stage' => $stage, 'created_at' => $dealCreated, 'updated_at' => $stageChanged, 'stage_changed_at' => $stageChanged];
            if ($isRealEstate) {
                $dealData['listing_commission_pct'] = $faker->randomFloat(2, 2.0, 3.5);
                $dealData['buyer_commission_pct'] = $faker->randomFloat(2, 2.0, 3.0);
                $contractPrice = $faker->numberBetween(150000, 800000);
                $dealData['contract_price'] = $contractPrice;
                $dealData['total_commission'] = round($contractPrice * ($dealData['listing_commission_pct'] + $dealData['buyer_commission_pct']) / 100, 2);
                $dealData['mls_number'] = $faker->numerify('#######');
                $dealData['listing_date'] = $faker->dateTimeBetween($dealCreated, min(\Carbon\Carbon::parse($dealCreated)->addDays(7), now()));
                // Use property address for title, clear wholesale fields
                $dealData['title'] = $lead->property->address . ' Transaction';
                $dealData['assignment_fee'] = null;
            }
            \App\Models\Deal::factory()->create($dealData);
        }
        return [$tenant ?? null, $allLeads ?? null, $i ?? null, $lead ?? null, $faker ?? null, $tenantId ?? null, $isRealEstate ?? null];
    }
}
