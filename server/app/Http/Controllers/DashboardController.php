<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use App\Services\DashboardWidgetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    /**
     * Show the admin/agent dashboard with KPI widgets.
     */
    public function index()
    {
        $user = auth()->user();
        // Field scouts get a simplified dashboard with only the property submission form
        if ($user->isFieldScout()) {
            return view('dashboard.field-scout');
        }
        $leadQuery = Lead::query();
        $dealQuery = Deal::query();
        $taskQuery = Task::query();
        if ($user->isAgent() || $user->isDispositionAgent()) {
            $leadQuery->where('agent_id', $user->id);
            $dealQuery->where('agent_id', $user->id);
            $taskQuery->where('agent_id', $user->id);
        }
        $totalLeads = (clone $leadQuery)->count();
        $leadsThisMonth = (clone $leadQuery)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $activeDeals = (clone $dealQuery)->whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->count();
        $closedThisMonth = (clone $dealQuery)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', now()->month)->count();
        $feeColumn = \App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'];
        $feesThisMonth = (clone $dealQuery)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', now()->month)->sum($feeColumn);
        $totalPipelineValue = (clone $dealQuery)->whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->sum('contract_price');
        $hotLeads = (clone $leadQuery)->where('temperature', \App\Support\Constants::ENUM_HOT)->whereNotIn(\App\Support\Constants::ENUM_STATUS, [\App\Support\Constants::ENUM_CLOSED, \App\Support\Constants::ENUM_DEAD])->count();
        $overdueTasks = (clone $taskQuery)->where('is_completed', false)->where('due_date', '<', now())->count();
        $upcomingTasks = (clone $taskQuery)->where('is_completed', false)->where('due_date', '<=', now()->addDays(7))->with(\App\Support\Constants::ENUM_LEAD)->orderBy('due_date')->limit(\App\Support\Constants::QUERY_LIMITS['LIMIT_8'])->get();
        // Recent leads (last 5)
        $recentLeads = (clone $leadQuery)->with(\App\Support\Constants::ENUM_AGENT)->latest()->limit(\App\Support\Constants::QUERY_LIMITS['LIMIT_5'])->get();
        // Pipeline Bottleneck (admin only)
        $pipelineBottleneck = collect();
        if ($user->isAdmin()) {
            $driver = DB::getDriverName();
            if ($driver === 'sqlite') {
                $avgDaysExpr = DB::raw("avg(julianday('now') - julianday(created_at)) as avg_days");
            } elseif ($driver === 'pgsql') {
                $avgDaysExpr = DB::raw("avg(EXTRACT(EPOCH FROM (NOW() - created_at)) / 86400) as avg_days");
            } else {
                $avgDaysExpr = DB::raw('avg(DATEDIFF(NOW(), created_at)) as avg_days');
            }
            $pipelineBottleneck = Deal::whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->select('stage', DB::raw('count(*) as deal_count'), $avgDaysExpr)->groupBy('stage')->orderByDesc('avg_days')->get();
        }
        // Team Performance Leaderboard (admin only)
        $teamPerformance = collect();
        if ($user->isAdmin()) {
            $teamPerformance = User::assignable($user->tenant)->get()->map(function ($agent) use ($feeColumn) {
                $dealsClosed = Deal::where('agent_id', $agent->id)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', now()->month)->count();
                $feesGenerated = Deal::where('agent_id', $agent->id)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereMonth('created_at', now()->month)->sum($feeColumn);
                return (object) compact(\App\Support\Constants::ENUM_AGENT, 'dealsClosed', 'feesGenerated');
            })->sortByDesc('dealsClosed')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_5']);
        }
        $activeWidgets = DashboardWidgetService::getActiveWidgets($user);
        return view('dashboard.index', compact('totalLeads', 'leadsThisMonth', 'activeDeals', 'closedThisMonth', 'feesThisMonth', 'totalPipelineValue', 'hotLeads', 'overdueTasks', 'upcomingTasks', 'recentLeads', 'pipelineBottleneck', 'teamPerformance', 'activeWidgets'));
    }
    public function updateWidgets(Request $request)
    {
        $request->validate(['widgets' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4']]);
        $user = auth()->user();
        $eligible = array_keys(DashboardWidgetService::getEligibleWidgets($user));
        $widgets = array_values(array_intersect($request->widgets, $eligible));
        $user->dashboard_widgets = $widgets;
        $user->save();
        return response()->json(['success' => true]);
    }
}
