<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait RedistributeRedistributeLeadsacrossmonthswithgrowthcurveOperation
{
    private function redistributeRedistributeLeadsacrossmonthswithgrowthcurve($endDate)
    {
        // ── Redistribute Leads across months with growth curve ──
        // Target distribution: gradually increasing leads per month
        // Oct: 18, Nov: 22, Dec: 15 (holidays), Jan: 28, Feb: 35, Mar: 82 (to reach ~200)
        $monthlyLeadTargets = ['2025-10' => 18, '2025-11' => 22, '2025-12' => 15, '2026-01' => 28, '2026-02' => 35, '2026-03' => 82];
        $leads = \App\Models\Lead::orderBy('id')->get();
        $leadIndex = 0;
        $sources = [\App\Support\Constants::ENUM_COLD_CALL, \App\Support\Constants::ENUM_DIRECT_MAIL, \App\Support\Constants::ENUM_WEBSITE, \App\Support\Constants::ENUM_REFERRAL, \App\Support\Constants::ENUM_DRIVING_FOR_DOLLARS, \App\Support\Constants::ENUM_LIST_IMPORT, \App\Support\Constants::ENUM_OTHER];
        // Weighted source distribution for realism
        $sourceWeights = [\App\Support\Constants::ENUM_COLD_CALL => 25, \App\Support\Constants::ENUM_DIRECT_MAIL => 20, \App\Support\Constants::ENUM_WEBSITE => 15, \App\Support\Constants::ENUM_REFERRAL => 12, \App\Support\Constants::ENUM_DRIVING_FOR_DOLLARS => 13, \App\Support\Constants::ENUM_LIST_IMPORT => 10, \App\Support\Constants::ENUM_OTHER => 5];
        $weightedSources = [];
        foreach ($sourceWeights as $source => $weight) {
            for ($w = 0; $w < $weight; $w++) {
                $weightedSources[] = $source;
            }
        }
        // Temperature distribution: older leads more likely cold, newer more warm/hot
        $tempDistributions = ['old' => [\App\Support\Constants::ENUM_COLD => 55, \App\Support\Constants::ENUM_WARM => 30, \App\Support\Constants::ENUM_HOT => 15], 'mid' => [\App\Support\Constants::ENUM_COLD => 35, \App\Support\Constants::ENUM_WARM => 40, \App\Support\Constants::ENUM_HOT => 25], \App\Support\Constants::ENUM_NEW => [\App\Support\Constants::ENUM_COLD => 20, \App\Support\Constants::ENUM_WARM => 35, \App\Support\Constants::ENUM_HOT => 45]];
        // Status distribution: older leads more likely closed/dead, newer more likely active
        $statusDistributions = ['old' => [\App\Support\Constants::ENUM_NEW => 2, \App\Support\Constants::ENUM_PROSPECTING => 5, \App\Support\Constants::ENUM_CONTACTING => 5, \App\Support\Constants::ENUM_ENGAGING => 5, \App\Support\Constants::ENUM_CONTACTED => 5, \App\Support\Constants::ENUM_NEGOTIATING => 8, \App\Support\Constants::ENUM_OFFER_PRESENTED => 10, \App\Support\Constants::ENUM_UNDER_CONTRACT => 10, \App\Support\Constants::ENUM_CLOSED => 30, \App\Support\Constants::ENUM_DEAD => 20], 'mid' => [\App\Support\Constants::ENUM_NEW => 5, \App\Support\Constants::ENUM_PROSPECTING => 10, \App\Support\Constants::ENUM_CONTACTING => 10, \App\Support\Constants::ENUM_ENGAGING => 12, \App\Support\Constants::ENUM_CONTACTED => 10, \App\Support\Constants::ENUM_NEGOTIATING => 15, \App\Support\Constants::ENUM_OFFER_PRESENTED => 12, \App\Support\Constants::ENUM_UNDER_CONTRACT => 10, \App\Support\Constants::ENUM_CLOSED => 10, \App\Support\Constants::ENUM_DEAD => 6], \App\Support\Constants::ENUM_NEW => [\App\Support\Constants::ENUM_NEW => 25, \App\Support\Constants::ENUM_PROSPECTING => 20, \App\Support\Constants::ENUM_CONTACTING => 15, \App\Support\Constants::ENUM_ENGAGING => 12, \App\Support\Constants::ENUM_CONTACTED => 8, \App\Support\Constants::ENUM_NEGOTIATING => 8, \App\Support\Constants::ENUM_OFFER_PRESENTED => 5, \App\Support\Constants::ENUM_UNDER_CONTRACT => 3, \App\Support\Constants::ENUM_CLOSED => 2, \App\Support\Constants::ENUM_DEAD => 2]];
        foreach ($monthlyLeadTargets as $yearMonth => $count) {
            [$year, $month] = explode('-', $yearMonth);
            $monthStart = \Carbon\Carbon::create($year, $month, 1);
            $monthEnd = $monthStart->copy()->endOfMonth();
            if ($monthEnd->gt($endDate)) {
                $monthEnd = $endDate->copy();
            }
            // Determine age bracket
            $monthsAgo = \Carbon\Carbon::now()->diffInMonths($monthStart);
            $ageBracket = $monthsAgo >= 4 ? 'old' : ($monthsAgo >= 2 ? 'mid' : \App\Support\Constants::ENUM_NEW);
            for ($i = 0; $i < $count && $leadIndex < $leads->count(); $i++) {
                $lead = $leads[$leadIndex];
                $createdAt = $this->randomDateInRange($monthStart, $monthEnd);
                // Pick weighted source
                $source = $weightedSources[array_rand($weightedSources)];
                // Pick weighted temperature
                $temperature = $this->weightedRandom($tempDistributions[$ageBracket]);
                // Pick weighted status
                $status = $this->weightedRandom($statusDistributions[$ageBracket]);
                // Motivation score correlates with temperature
                $motivationBase = match ($temperature) {
                    \App\Support\Constants::ENUM_HOT => rand(65, 100),
                    \App\Support\Constants::ENUM_WARM => rand(35, 70),
                    \App\Support\Constants::ENUM_COLD => rand(0, 40),
                };
                \Illuminate\Support\Facades\DB::table(\App\Support\Constants::ENUM_LEADS)->where('id', $lead->id)->update(['created_at' => $createdAt, 'updated_at' => $this->randomDateInRange($createdAt, min($endDate, $createdAt->copy()->addDays(rand(1, 30)))), 'lead_source' => $source, 'temperature' => $temperature, \App\Support\Constants::ENUM_STATUS => $status, 'motivation_score' => $motivationBase]);
                $leadIndex++;
            }
        }
        return [$yearMonth ?? null, $year ?? null, $month ?? null, $monthStart ?? null, $monthEnd ?? null, $endDate ?? null, $i ?? null, $lead ?? null, $createdAt ?? null];
    }
}
