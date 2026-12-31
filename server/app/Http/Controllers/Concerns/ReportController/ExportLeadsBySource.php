<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait ExportLeadsBySource
{
    /**
     * Export leads by source as CSV.
     */
    public function exportLeadsBySource(\Illuminate\Http\Request $request)
    {
        $from = $request->get('from', now()->subMonths(6)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $query = \App\Models\Lead::whereBetween('created_at', [$from, $to . ' 23:59:59']);
        if (auth()->user()->isAgent()) {
            $query->where('agent_id', auth()->id());
        }
        $leads = $query->select('lead_source', \Illuminate\Support\Facades\DB::raw('count(*) as count'))->groupBy('lead_source')->get();
        return response()->streamDownload(function () use ($leads) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Source', 'Count']);
            foreach ($leads as $row) {
                fputcsv($handle, [ucfirst(str_replace('_', ' ', $row->lead_source)), $row->count]);
            }
            fclose($handle);
        }, 'leads-by-source.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
