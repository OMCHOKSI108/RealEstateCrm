<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait ExportListStacking
{
    /**
     * Export list stacking report as CSV.
     */
    public function exportListStacking()
    {
        $listStacking = \Illuminate\Support\Facades\DB::table('list_leads')->join(\App\Support\Constants::ENUM_LEADS, 'list_leads.lead_id', '=', 'leads.id')->where('leads.tenant_id', auth()->user()->tenant_id)->select('list_leads.lead_id', \Illuminate\Support\Facades\DB::raw('count(DISTINCT list_leads.list_id) as list_count'))->groupBy('list_leads.lead_id')->get();
        $stackDepth = ['1 List' => $listStacking->where('list_count', 1)->count(), '2 Lists' => $listStacking->where('list_count', 2)->count(), '3+ Lists' => $listStacking->where('list_count', '>=', 3)->count()];
        return response()->streamDownload(function () use ($stackDepth) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Stack Depth', 'Lead Count']);
            foreach ($stackDepth as $depth => $count) {
                fputcsv($handle, [$depth, $count]);
            }
            fclose($handle);
        }, 'list-stacking.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
