<?php

namespace App\Http\Controllers\Concerns\AiController;

trait GoalRecommendations
{
    // ── Goal Recommendations ──────────────────────
    public function goalRecommendations()
    {
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $now = now();
        $monthAgo = $now->copy()->subMonth();
        $currentMetrics = ['total_leads' => \App\Models\Lead::count(), 'leads_this_month' => \App\Models\Lead::where('created_at', '>=', $monthAgo)->count(), 'active_deals' => \App\Models\Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->count(), 'deals_closed_this_month' => \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->where('updated_at', '>=', $monthAgo)->count(), 'revenue_this_month' => \Fmt::currency(\App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->where('updated_at', '>=', $monthAgo)->sum(\App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'])), 'total_buyers' => \App\Models\Buyer::count(), 'active_goals' => \App\Models\Goal::where('is_active', true)->count(), 'activities_this_month' => \App\Models\Activity::where('created_at', '>=', $monthAgo)->count(), 'avg_days_to_close' => \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereNotNull('contract_date')->whereNotNull('closing_date')->count() > 0 ? round(\App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->get()->avg(fn($d) => $d->contract_date && $d->closing_date ? $d->contract_date->diffInDays($d->closing_date) : 0)) : 'N/A', 'pipeline_value' => \Fmt::currency(\App\Models\Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->sum('contract_price'))];
        return $this->runAiRequest(function () use ($ai, $currentMetrics) {
            $result = $ai->recommendGoals($currentMetrics);
            \App\Models\AiLog::record('goal_recommendations', $result['analysis'] ?? '', ['prompt_summary' => 'AI goal recommendations', 'metadata' => ['goals_count' => count($result[\App\Support\Constants::ENUM_GOALS] ?? [])]]);
            return ['analysis' => $result['analysis'] ?? '', \App\Support\Constants::ENUM_GOALS => $result[\App\Support\Constants::ENUM_GOALS] ?? []];
        });
    }
}
