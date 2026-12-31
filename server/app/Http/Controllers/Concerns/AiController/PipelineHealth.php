<?php

namespace App\Http\Controllers\Concerns\AiController;

trait PipelineHealth
{
    // ── Feature 15: AI Pipeline Health ──────────────────────
    public function pipelineHealth()
    {
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $deals = \App\Models\Deal::all();
        $stages = \App\Models\Deal::stageLabels();
        $metrics = [];
        foreach ($stages as $key => $label) {
            $stageDeals = $deals->where('stage', $key);
            $count = $stageDeals->count();
            $avgDays = $count > 0 ? round($stageDeals->avg(fn($d) => $d->stage_changed_at ? (int) now()->diffInDays($d->stage_changed_at, true) : 0)) : 0;
            $value = \Fmt::currency($stageDeals->sum('contract_price'));
            $metrics[] = "{$label}: {$count} deals, avg {$avgDays}d in stage, value {$value}";
        }
        // Summary stats
        $activeDeals = $deals->whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST]);
        $metrics[] = "";
        $metrics[] = "SUMMARY:";
        $metrics[] = "Total active deals: {$activeDeals->count()}";
        $metrics[] = "Total pipeline value: " . \Fmt::currency($activeDeals->sum('contract_price'));
        $feeCol = \App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'];
        $feeLabel = \App\Services\BusinessModeService::isRealEstate() ? 'Total commissions' : 'Total assignment fees';
        $metrics[] = "{$feeLabel}: " . \Fmt::currency($activeDeals->sum($feeCol));
        $stuckDeals = $activeDeals->filter(fn($d) => $d->stage_changed_at && now()->diffInDays($d->stage_changed_at, true) > 7)->count();
        $metrics[] = "Deals stuck >7 days: {$stuckDeals}";
        $closedThisMonth = $deals->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->filter(fn($d) => $d->updated_at && $d->updated_at->isCurrentMonth())->count();
        $metrics[] = "Deals closed this month: {$closedThisMonth}";
        $closedTotal = $deals->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->count();
        $totalDeals = $deals->count();
        $conversionRate = $totalDeals > 0 ? round($closedTotal / $totalDeals * 100, 1) : 0;
        $metrics[] = "Overall conversion rate: {$conversionRate}%";
        return $this->runAiRequest(function () use ($ai, $metrics) {
            $analysis = $ai->pipelineHealth($metrics);
            \App\Models\AiLog::record(\App\Support\Constants::ENUM_PIPELINE_HEALTH, $analysis, ['prompt_summary' => 'Pipeline health analysis (dashboard)']);
            return ['analysis' => $analysis];
        });
    }
}
