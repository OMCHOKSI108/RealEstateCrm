<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait RedistributeRedistributeDealsacrossmonthsOperation
{
    private function redistributeRedistributeDealsacrossmonths($endDate, $yearMonth, $year, $month, $monthStart, $monthEnd, $i, $createdAt)
    {
        // ── Redistribute Deals across months ──
        // Deals created after their leads, with realistic stage progression
        // Target: some closed_won in each month for the bar chart
        $deals = \App\Models\Deal::orderBy('id')->get();
        $dealStages = [\App\Support\Constants::ENUM_PROSPECTING, \App\Support\Constants::ENUM_CONTACTING, \App\Support\Constants::ENUM_ENGAGING, \App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_DISPOSITIONS, \App\Support\Constants::ENUM_ASSIGNED, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST];
        // Monthly deal targets with closed_won for each month
        $monthlyDealTargets = ['2025-10' => ['total' => 5, \App\Support\Constants::ENUM_CLOSED_WON => 2], '2025-11' => ['total' => 7, \App\Support\Constants::ENUM_CLOSED_WON => 3], '2025-12' => ['total' => 5, \App\Support\Constants::ENUM_CLOSED_WON => 2], '2026-01' => ['total' => 8, \App\Support\Constants::ENUM_CLOSED_WON => 3], '2026-02' => ['total' => 10, \App\Support\Constants::ENUM_CLOSED_WON => 4], '2026-03' => ['total' => 15, \App\Support\Constants::ENUM_CLOSED_WON => 5]];
        $dealIndex = 0;
        foreach ($monthlyDealTargets as $yearMonth => $targets) {
            [$year, $month] = explode('-', $yearMonth);
            $monthStart = \Carbon\Carbon::create($year, $month, 1);
            $monthEnd = $monthStart->copy()->endOfMonth();
            if ($monthEnd->gt($endDate)) {
                $monthEnd = $endDate->copy();
            }
            for ($i = 0; $i < $targets['total'] && $dealIndex < $deals->count(); $i++) {
                $deal = $deals[$dealIndex];
                $createdAt = $this->randomDateInRange($monthStart, $monthEnd);
                // First N deals in each month are closed_won
                if ($i < $targets[\App\Support\Constants::ENUM_CLOSED_WON]) {
                    $stage = \App\Support\Constants::ENUM_CLOSED_WON;
                    $closingDate = $createdAt->copy()->addDays(rand(7, 45));
                    $contractDate = $createdAt->copy()->addDays(rand(1, 10));
                } elseif ($i === $targets['total'] - 1) {
                    $stage = \App\Support\Constants::ENUM_CLOSED_LOST;
                    $closingDate = null;
                    $contractDate = null;
                } else {
                    // Active stages - newer months have earlier pipeline stages
                    $activeStages = [\App\Support\Constants::ENUM_PROSPECTING, \App\Support\Constants::ENUM_CONTACTING, \App\Support\Constants::ENUM_ENGAGING, \App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_DISPOSITIONS, \App\Support\Constants::ENUM_ASSIGNED, \App\Support\Constants::ENUM_CLOSING];
                    $stage = $activeStages[array_rand($activeStages)];
                    $closingDate = in_array($stage, [\App\Support\Constants::ENUM_CLOSING]) ? \Carbon\Carbon::now()->addDays(rand(5, 30)) : null;
                    $contractDate = in_array($stage, [\App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_ASSIGNED, \App\Support\Constants::ENUM_DISPOSITIONS]) ? $createdAt->copy()->addDays(rand(3, 15)) : null;
                }
                $stageChangedAt = $this->randomDateInRange($createdAt, min($endDate, $createdAt->copy()->addDays(rand(2, 20))));
                // Realistic pricing
                $contractPrice = rand(45, 350) * 1000;
                $assignmentFee = rand(3, 25) * 1000;
                \Illuminate\Support\Facades\DB::table(\App\Support\Constants::ENUM_DEALS)->where('id', $deal->id)->update(['stage' => $stage, 'stage_changed_at' => $stageChangedAt, 'contract_price' => $contractPrice, 'assignment_fee' => $assignmentFee, 'contract_date' => $contractDate, 'closing_date' => $closingDate, 'created_at' => $createdAt, 'updated_at' => $stageChangedAt]);
                $dealIndex++;
            }
        }
        return [$endDate ?? null];
    }
}
