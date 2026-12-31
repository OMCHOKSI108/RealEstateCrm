<?php

namespace App\Http\Controllers\Concerns\AiController;

trait WeeklyDigest
{
    // ── Feature 8: Dashboard Weekly Digest ──────────────────────
    public function weeklyDigest()
    {
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $tenantId = auth()->user()->tenant_id;
        $now = now();
        $weekAgo = $now->copy()->subWeek();
        $monthAgo = $now->copy()->subMonth();
        $kpiData = ['total_leads' => \App\Models\Lead::count(), 'leads_this_week' => \App\Models\Lead::where('created_at', '>=', $weekAgo)->count(), 'leads_this_month' => \App\Models\Lead::where('created_at', '>=', $monthAgo)->count(), 'hot_leads' => \App\Models\Lead::where('temperature', \App\Support\Constants::ENUM_HOT)->count(), 'active_deals' => \App\Models\Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST, \App\Support\Constants::ENUM_DEAD])->count(), 'deals_closed_this_month' => \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->where('updated_at', '>=', $monthAgo)->count(), 'total_pipeline_value' => \Fmt::currency(\App\Models\Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST, \App\Support\Constants::ENUM_DEAD])->sum('contract_price')), 'total_fees_this_month' => \Fmt::currency(\App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->where('updated_at', '>=', $monthAgo)->sum(\App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'])), 'total_buyers' => \App\Models\Buyer::count(), 'pending_tasks' => \App\Models\Task::where('is_completed', false)->count(), 'overdue_tasks' => \App\Models\Task::where('is_completed', false)->where('due_date', '<', $now)->count()];
        return $this->runAiRequest(function () use ($ai, $kpiData) {
            $digest = $ai->generateWeeklyDigest($kpiData);
            \App\Models\AiLog::record(\App\Support\Constants::ENUM_DIGEST, $digest, ['prompt_summary' => 'Weekly AI digest (dashboard)']);
            return [\App\Support\Constants::ENUM_DIGEST => $digest];
        });
    }
}
