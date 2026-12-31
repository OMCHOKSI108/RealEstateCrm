<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait ExportTeamPerformance
{
    /**
     * Export team performance as CSV.
     */
    public function exportTeamPerformance(\Illuminate\Http\Request $request)
    {
        $from = $request->get('from', now()->subMonths(6)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $teamPerformance = \App\Models\User::assignable(auth()->user()->tenant)->get()->map(function ($agent) use ($from, $to) {
            $leadsContacted = \App\Models\Lead::where('agent_id', $agent->id)->where(\App\Support\Constants::ENUM_STATUS, '!=', \App\Support\Constants::ENUM_NEW)->whereBetween('created_at', [$from, $to . ' 23:59:59'])->count();
            $dealsClosed = \App\Models\Deal::where('agent_id', $agent->id)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->count();
            $feesGenerated = \App\Models\Deal::where('agent_id', $agent->id)->where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->sum(\App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column']);
            return (object) compact(\App\Support\Constants::ENUM_AGENT, 'leadsContacted', 'dealsClosed', 'feesGenerated');
        });
        return response()->streamDownload(function () use ($teamPerformance) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Agent', 'Leads Contacted', 'Deals Closed', 'Fees Generated']);
            foreach ($teamPerformance as $row) {
                fputcsv($handle, [$row->agent->name, $row->leadsContacted, $row->dealsClosed, \Fmt::currency($row->feesGenerated)]);
            }
            fclose($handle);
        }, 'team-performance.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
