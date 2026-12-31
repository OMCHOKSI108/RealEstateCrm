<?php

namespace App\Http\Controllers\Concerns\AiController;

trait CampaignInsights
{
    // ── Campaign Insights ──────────────────────
    public function campaignInsights(\Illuminate\Http\Request $request)
    {
        $request->validate(['campaign_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $campaign = \App\Models\Campaign::findOrFail($request->campaign_id);
        $leadCount = \App\Models\Lead::where('campaign_id', $campaign->id)->count();
        $dealCount = \App\Models\Deal::whereHas(\App\Support\Constants::ENUM_LEAD, fn($q) => $q->where('campaign_id', $campaign->id))->count();
        $closedDeals = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereHas(\App\Support\Constants::ENUM_LEAD, fn($q) => $q->where('campaign_id', $campaign->id))->count();
        $revenue = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereHas(\App\Support\Constants::ENUM_LEAD, fn($q) => $q->where('campaign_id', $campaign->id))->sum(\App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column']);
        $campaignData = ['name' => $campaign->name, \App\Support\Constants::ENUM_TYPE => $campaign->type, \App\Support\Constants::ENUM_STATUS => $campaign->status, 'budget' => \Fmt::currency($campaign->budget ?? 0), 'actual_spend' => \Fmt::currency($campaign->actual_spend ?? 0), 'start_date' => $campaign->start_date?->format('M d, Y') ?? 'N/A', 'end_date' => $campaign->end_date?->format('M d, Y') ?? 'N/A', 'lead_count' => $leadCount, 'lead_target' => $campaign->target_lead_count ?? 'N/A', 'deal_count' => $dealCount, 'closed_deals' => $closedDeals, 'revenue' => \Fmt::currency($revenue), 'cost_per_lead' => $leadCount > 0 ? \Fmt::currency(($campaign->actual_spend ?? 0) / $leadCount) : 'N/A', 'conversion_rate' => $leadCount > 0 ? round($dealCount / $leadCount * 100, 1) . '%' : 'N/A', 'close_rate' => $dealCount > 0 ? round($closedDeals / $dealCount * 100, 1) . '%' : 'N/A', 'roi' => ($campaign->actual_spend ?? 0) > 0 ? round(($revenue - ($campaign->actual_spend ?? 0)) / ($campaign->actual_spend ?? 1) * 100, 1) . '%' : 'N/A'];
        return $this->runAiRequest(function () use ($ai, $campaign, $campaignData) {
            $analysis = $ai->analyzeCampaign($campaignData);
            \App\Models\AiLog::record('campaign_insights', $analysis, ['model_type' => \App\Models\Campaign::class, 'model_id' => $campaign->id, 'prompt_summary' => "Campaign insights for {$campaign->name}"]);
            return ['analysis' => $analysis];
        });
    }
}
