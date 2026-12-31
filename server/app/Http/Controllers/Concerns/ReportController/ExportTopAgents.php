<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait ExportTopAgents
{
    /**
     * Export top agents as CSV.
     */
    public function exportTopAgents(\Illuminate\Http\Request $request)
    {
        $from = $request->get('from', now()->subMonths(6)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $agents = \App\Models\Deal::where('stage', \App\Support\Constants::ENUM_CLOSED_WON)->whereBetween('deals.created_at', [$from, $to . ' 23:59:59'])->select('agent_id', \Illuminate\Support\Facades\DB::raw('count(*) as deals_closed'), \Illuminate\Support\Facades\DB::raw('sum(' . \App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'] . ') as total_fees'))->groupBy('agent_id')->with(\App\Support\Constants::ENUM_AGENT)->orderByDesc(\App\Support\Constants::ENUM_DEALS_CLOSED)->get();
        return response()->streamDownload(function () use ($agents) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Agent', 'Deals Closed', 'Total Fees']);
            foreach ($agents as $row) {
                fputcsv($handle, [$row->agent->name ?? '-', $row->deals_closed, \Fmt::currency($row->total_fees)]);
            }
            fclose($handle);
        }, 'top-agents.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
