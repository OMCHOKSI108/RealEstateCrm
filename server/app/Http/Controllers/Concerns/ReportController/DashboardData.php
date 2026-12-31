<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait DashboardData
{
    /**
     * Get dashboard chart data via AJAX.
     * Supports independent widget loading via ?widget= parameter.
     */
    public function dashboardData(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        $widget = $request->get('widget');
        // Disposition agents can only access pipeline and KPI widgets
        $leadWidgets = [\App\Support\Constants::ENUM_MONTHLY, 'sources', 'lead_source_roi'];
        if ($user->isDispositionAgent() && $widget && in_array($widget, $leadWidgets)) {
            return response()->json([]);
        }
        // Monthly chart data
        if (!$widget || $widget === \App\Support\Constants::ENUM_MONTHLY) {
            $months = [];
            $leadsPerMonth = [];
            $dealsPerMonth = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $months[] = $date->format('M Y');
                $lq = \App\Models\Lead::whereMonth('created_at', $date->month)->whereYear('created_at', $date->year);
                if ($user->isAgent()) {
                    $lq->where('agent_id', $user->id);
                }
                $leadsPerMonth[] = $lq->count();
                $dq = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year);
                if ($user->isAgent()) {
                    $dq->where('agent_id', $user->id);
                }
                $dealsPerMonth[] = $dq->count();
            }
            if ($widget === \App\Support\Constants::ENUM_MONTHLY) {
                return response()->json(compact('months', 'leadsPerMonth', 'dealsPerMonth'));
            }
        }
        // Lead sources data
        if (!$widget || $widget === 'sources') {
            $sourceQuery = \App\Models\Lead::select('lead_source', \Illuminate\Support\Facades\DB::raw('count(*) as count'))->groupBy('lead_source');
            if ($user->isAgent()) {
                $sourceQuery->where('agent_id', $user->id);
            }
            $leadSources = $sourceQuery->get();
            if ($widget === 'sources') {
                return response()->json(compact('leadSources'));
            }
        }
        // Lead Source ROI (admin only)
        if ($widget === 'lead_source_roi' && $user->isAdmin()) {
            $tenantId = $user->tenant_id;
            $costs = \App\Models\LeadSourceCost::where('tenant_id', $tenantId)->pluck('monthly_budget', 'lead_source');
            $sourceQuery = \App\Models\Lead::select('lead_source', \Illuminate\Support\Facades\DB::raw('count(*) as count'))->groupBy('lead_source');
            $leadSources = $sourceQuery->get();
            $roi = [];
            foreach ($leadSources as $source) {
                $budget = $costs[$source->lead_source] ?? 0;
                $closedFromSource = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereHas(\App\Support\Constants::ENUM_LEAD, fn($q) => $q->where('lead_source', $source->lead_source))->count();
                $roi[] = ['source' => $source->lead_source, \App\Support\Constants::ENUM_LEADS => $source->count, \App\Support\Constants::ENUM_CLOSED => $closedFromSource, 'budget' => $budget, 'cost_per_lead' => $source->count > 0 && $budget > 0 ? round($budget / $source->count, 2) : 0, 'cost_per_deal' => $closedFromSource > 0 && $budget > 0 ? round($budget / $closedFromSource, 2) : 0];
            }
            return response()->json(['leadSourceROI' => $roi]);
        }
        // Pipeline value by stage
        if (!$widget || $widget === 'pipeline') {
            $pipelineValue = \App\Models\Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->select('stage', \Illuminate\Support\Facades\DB::raw('sum(contract_price) as total'));
            if ($user->isAgent()) {
                $pipelineValue->where('agent_id', $user->id);
            }
            $pipelineValue = $pipelineValue->groupBy('stage')->get();
            if ($widget === 'pipeline') {
                return response()->json(compact('pipelineValue'));
            }
        }
        // KPI data
        $leadQuery = \App\Models\Lead::query();
        $dealQuery = \App\Models\Deal::query();
        if ($user->isAgent()) {
            $leadQuery->where('agent_id', $user->id);
            $dealQuery->where('agent_id', $user->id);
        }
        $totalLeadsThisMonth = (clone $leadQuery)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $totalLeadsLastMonth = (clone $leadQuery)->whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->count();
        $leadChange = $totalLeadsLastMonth > 0 ? round(($totalLeadsThisMonth - $totalLeadsLastMonth) / $totalLeadsLastMonth * 100, 1) : 0;
        $activeDeals = (clone $dealQuery)->whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->count();
        $closedThisMonth = (clone $dealQuery)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', now()->month)->count();
        $feesThisMonth = (clone $dealQuery)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', now()->month)->sum(\App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column']);
        // Full response (backwards compatible)
        return response()->json(['leadSources' => $leadSources ?? [], 'months' => $months ?? [], 'leadsPerMonth' => $leadsPerMonth ?? [], 'dealsPerMonth' => $dealsPerMonth ?? [], 'pipelineValue' => $pipelineValue ?? [], 'kpi' => ['totalLeadsThisMonth' => $totalLeadsThisMonth, 'leadChange' => $leadChange, 'activeDeals' => $activeDeals, 'closedThisMonth' => $closedThisMonth, 'feesThisMonth' => $feesThisMonth]]);
    }
}
