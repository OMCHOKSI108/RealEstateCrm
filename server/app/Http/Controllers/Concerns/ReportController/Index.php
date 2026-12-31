<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait Index
{
    /**
     * Show the reports page with date range and agent filters.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $from = $request->get('from', now()->subMonths(6)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $agentId = $request->get('agent_id');
        $leadQuery = \App\Models\Lead::whereBetween('created_at', [$from, $to . ' 23:59:59']);
        $dealQuery = \App\Models\Deal::whereBetween('created_at', [$from, $to . ' 23:59:59']);
        if (auth()->user()->isAgent()) {
            $leadQuery->where('agent_id', auth()->id());
            $dealQuery->where('agent_id', auth()->id());
        } elseif ($agentId) {
            $leadQuery->where('agent_id', $agentId);
            $dealQuery->where('agent_id', $agentId);
        }
        // Leads by source
        $leadsBySource = (clone $leadQuery)->select('lead_source', \Illuminate\Support\Facades\DB::raw('count(*) as count'))->groupBy('lead_source')->get();
        // Conversion rate
        $totalLeads = (clone $leadQuery)->count();
        $closedDeals = (clone $dealQuery)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->count();
        $conversionRate = $totalLeads > 0 ? round($closedDeals / $totalLeads * 100, 1) : 0;
        // Top agents (admin only)
        $topAgents = [];
        if (auth()->user()->isAdmin()) {
            $topAgents = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->select('agent_id', \Illuminate\Support\Facades\DB::raw('count(*) as deals_closed'), \Illuminate\Support\Facades\DB::raw('sum(' . \App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'] . ') as total_fees'))->groupBy('agent_id')->with(\App\Support\Constants::ENUM_AGENT)->orderByDesc(\App\Support\Constants::ENUM_DEALS_CLOSED)->get();
        }
        $agents = auth()->user()->isAdmin() ? \App\Models\User::assignable(auth()->user()->tenant)->orderBy('name')->get() : collect();
        // Pipeline bottleneck: avg days per stage
        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        if ($driver === 'sqlite') {
            $avgDaysExpr = \Illuminate\Support\Facades\DB::raw("avg(julianday('now') - julianday(created_at)) as avg_days");
        } elseif ($driver === 'pgsql') {
            $avgDaysExpr = \Illuminate\Support\Facades\DB::raw("avg(EXTRACT(EPOCH FROM (NOW() - created_at)) / 86400) as avg_days");
        } else {
            $avgDaysExpr = \Illuminate\Support\Facades\DB::raw('avg(DATEDIFF(NOW(), created_at)) as avg_days');
        }
        $pipelineBottleneck = \App\Models\Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->select('stage', \Illuminate\Support\Facades\DB::raw('count(*) as deal_count'), $avgDaysExpr)->groupBy('stage')->orderByDesc('avg_days')->get();
        // Conversion funnel — mode-aware statuses
        $isRealEstate = \App\Services\BusinessModeService::isRealEstate();
        $funnelStages = $isRealEstate ? [\App\Support\Constants::ENUM_NEW, \App\Support\Constants::ENUM_INQUIRY, \App\Support\Constants::ENUM_CONSULTATION, 'listing_signed', \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_CLOSED_WON] : [\App\Support\Constants::ENUM_NEW, \App\Support\Constants::ENUM_CONTACTED, \App\Support\Constants::ENUM_NEGOTIATING, \App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_CLOSED_WON];
        $funnel = [];
        foreach ($funnelStages as $stage) {
            if (in_array($stage, [\App\Support\Constants::ENUM_CLOSED_WON])) {
                $funnel[$stage] = (clone $dealQuery)->where('stage', $stage)->count();
            } else {
                $funnel[$stage] = (clone $leadQuery)->where(\App\Support\Constants::ENUM_STATUS, $stage)->count();
            }
        }
        // Lead source ROI (admin only)
        $leadSourceROI = [];
        if (auth()->user()->isAdmin()) {
            $tenantId = auth()->user()->tenant_id;
            $costs = \App\Models\LeadSourceCost::where('tenant_id', $tenantId)->pluck('monthly_budget', 'lead_source');
            foreach ($leadsBySource as $source) {
                $budget = $costs[$source->lead_source] ?? 0;
                $closedFromSource = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereHas(\App\Support\Constants::ENUM_LEAD, fn($q) => $q->where('lead_source', $source->lead_source))->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->count();
                $leadSourceROI[] = (object) ['source' => $source->lead_source, \App\Support\Constants::ENUM_LEADS => $source->count, \App\Support\Constants::ENUM_CLOSED => $closedFromSource, 'budget' => $budget, 'cost_per_lead' => $source->count > 0 && $budget > 0 ? round($budget / $source->count, 2) : 0, 'cost_per_deal' => $closedFromSource > 0 && $budget > 0 ? round($budget / $closedFromSource, 2) : 0];
            }
        }
        // Buyer match rate (admin only) — scoped to current tenant
        $buyerMatchRate = [];
        if (auth()->user()->isAdmin()) {
            $tenantMatchQuery = \App\Models\DealBuyerMatch::whereHas(\App\Support\Constants::ENUM_DEAL, fn($q) => $q->where('tenant_id', auth()->user()->tenant_id));
            $totalMatches = (clone $tenantMatchQuery)->count();
            $notified = (clone $tenantMatchQuery)->whereNotNull('notified_at')->count();
            $responded = (clone $tenantMatchQuery)->whereNotNull('responded_at')->count();
            $interested = (clone $tenantMatchQuery)->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_INTERESTED)->count();
            $buyerMatchRate = compact('totalMatches', 'notified', 'responded', \App\Support\Constants::ENUM_INTERESTED);
        }
        // Team performance leaderboard (admin only) — uses aggregate queries to avoid N+1
        $teamPerformance = [];
        if (auth()->user()->isAdmin()) {
            $tenantId = auth()->user()->tenant_id;
            $agentIds = \App\Models\User::assignable(auth()->user()->tenant)->pluck('id');
            $leadsContactedMap = \App\Models\Lead::whereIn('agent_id', $agentIds)->where(\App\Support\Constants::ENUM_STATUS, '!=', \App\Support\Constants::ENUM_NEW)->whereBetween('created_at', [$from, $to . ' 23:59:59'])->selectRaw('agent_id, count(*) as cnt')->groupBy('agent_id')->pluck('cnt', 'agent_id');
            $offerStatuses = $isRealEstate ? [\App\Support\Constants::ENUM_OFFER_RECEIVED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_PENDING, \App\Support\Constants::ENUM_CLOSED_WON] : [\App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON];
            $offersMadeMap = \App\Models\Lead::whereIn('agent_id', $agentIds)->whereIn(\App\Support\Constants::ENUM_STATUS, $offerStatuses)->whereBetween('created_at', [$from, $to . ' 23:59:59'])->selectRaw('agent_id, count(*) as cnt')->groupBy('agent_id')->pluck('cnt', 'agent_id');
            $dealsClosedMap = \App\Models\Deal::whereIn('agent_id', $agentIds)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->selectRaw('agent_id, count(*) as cnt, sum(' . \App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'] . ') as fees')->groupBy('agent_id')->get()->keyBy('agent_id');
            $teamPerformance = \App\Models\User::assignable(auth()->user()->tenant)->get()->map(function ($agent) use ($leadsContactedMap, $offersMadeMap, $dealsClosedMap) {
                $closedRow = $dealsClosedMap->get($agent->id);
                return (object) [\App\Support\Constants::ENUM_AGENT => $agent, 'leadsContacted' => $leadsContactedMap->get($agent->id, 0), 'offersMade' => $offersMadeMap->get($agent->id, 0), 'dealsClosed' => $closedRow->cnt ?? 0, 'feesGenerated' => $closedRow->fees ?? 0];
            })->sortByDesc('dealsClosed');
        }
        // List Stacking Report — scoped to current tenant
        $listStacking = \Illuminate\Support\Facades\DB::table('list_leads')->join(\App\Support\Constants::ENUM_LEADS, 'list_leads.lead_id', '=', 'leads.id')->where('leads.tenant_id', auth()->user()->tenant_id)->select('list_leads.lead_id', \Illuminate\Support\Facades\DB::raw('count(DISTINCT list_leads.list_id) as list_count'))->groupBy('list_leads.lead_id')->get();
        $stackDepth = ['1_list' => $listStacking->where('list_count', 1)->count(), '2_lists' => $listStacking->where('list_count', 2)->count(), '3_plus' => $listStacking->where('list_count', '>=', 3)->count()];
        // Conversion trend (monthly) — last 6 months of data within range
        $conversionTrend = [];
        $trendStart = max($from, now()->subMonths(6)->format('Y-m-d'));
        for ($m = 0; $m < 6; $m++) {
            $monthStart = now()->subMonths(5 - $m)->startOfMonth();
            $monthEnd = now()->subMonths(5 - $m)->endOfMonth();
            if ($monthEnd->format('Y-m-d') < $trendStart) {
                continue;
            }
            $monthLeads = \App\Models\Lead::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $monthClosed = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('stage_changed_at', [$monthStart, $monthEnd])->count();
            $conversionTrend[] = (object) ['month' => $monthStart->format('M Y'), \App\Support\Constants::ENUM_LEADS => $monthLeads, \App\Support\Constants::ENUM_CLOSED => $monthClosed, 'rate' => $monthLeads > 0 ? round($monthClosed / $monthLeads * 100, 1) : 0];
        }
        // Lead-to-close velocity (avg days from lead creation to closed_won)
        $velocityData = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->join(\App\Support\Constants::ENUM_LEADS, 'deals.lead_id', '=', 'leads.id')->when($driver === 'sqlite', function ($q) {
            $q->selectRaw('AVG(julianday(deals.stage_changed_at) - julianday(leads.created_at)) as avg_days')->selectRaw('MIN(julianday(deals.stage_changed_at) - julianday(leads.created_at)) as min_days')->selectRaw('MAX(julianday(deals.stage_changed_at) - julianday(leads.created_at)) as max_days');
        })->when($driver === 'pgsql', function ($q) {
            $q->selectRaw('AVG(EXTRACT(EPOCH FROM (deals.stage_changed_at - leads.created_at)) / 86400) as avg_days')->selectRaw('MIN(EXTRACT(EPOCH FROM (deals.stage_changed_at - leads.created_at)) / 86400) as min_days')->selectRaw('MAX(EXTRACT(EPOCH FROM (deals.stage_changed_at - leads.created_at)) / 86400) as max_days');
        })->when($driver !== 'sqlite' && $driver !== 'pgsql', function ($q) {
            $q->selectRaw('AVG(DATEDIFF(deals.stage_changed_at, leads.created_at)) as avg_days')->selectRaw('MIN(DATEDIFF(deals.stage_changed_at, leads.created_at)) as min_days')->selectRaw('MAX(DATEDIFF(deals.stage_changed_at, leads.created_at)) as max_days');
        })->first();
        $leadVelocity = (object) ['avg' => round($velocityData->avg_days ?? 0), 'min' => round($velocityData->min_days ?? 0), 'max' => round($velocityData->max_days ?? 0)];
        // Agent comparison chart data (admin only)
        $agentComparison = [];
        if (auth()->user()->isAdmin() && count($topAgents)) {
            foreach ($topAgents->take(\App\Support\Constants::QUERY_LIMITS['TAKE_5']) as $ta) {
                $agentComparison[] = (object) ['name' => $ta->agent->name ?? 'Unknown', \App\Support\Constants::ENUM_CLOSED => $ta->deals_closed, 'fees' => $ta->total_fees];
            }
        }
        return view('reports.index', compact('leadsBySource', 'totalLeads', 'closedDeals', 'conversionRate', 'topAgents', 'agents', 'from', 'to', 'agentId', 'pipelineBottleneck', 'funnel', 'leadSourceROI', 'buyerMatchRate', 'teamPerformance', 'stackDepth', 'conversionTrend', 'leadVelocity', 'agentComparison'));
    }
}
