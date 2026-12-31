<?php

namespace App\Http\Controllers\Concerns\ReportController;

trait ExportFunnel
{
    /**
     * Export conversion funnel as CSV.
     */
    public function exportFunnel(\Illuminate\Http\Request $request)
    {
        $from = $request->get('from', now()->subMonths(6)->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $isRealEstate = \App\Services\BusinessModeService::isRealEstate();
        $funnelStages = $isRealEstate ? [\App\Support\Constants::ENUM_NEW, \App\Support\Constants::ENUM_INQUIRY, \App\Support\Constants::ENUM_CONSULTATION, 'listing_signed', \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_CLOSED_WON] : [\App\Support\Constants::ENUM_NEW, \App\Support\Constants::ENUM_CONTACTED, \App\Support\Constants::ENUM_NEGOTIATING, \App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_CLOSED_WON];
        $funnel = [];
        foreach ($funnelStages as $stage) {
            if ($stage === \App\Support\Constants::ENUM_CLOSED_WON) {
                $funnel[$stage] = \App\Models\Deal::where('stage', $stage)->whereBetween('created_at', [$from, $to . ' 23:59:59'])->count();
            } else {
                $funnel[$stage] = \App\Models\Lead::where(\App\Support\Constants::ENUM_STATUS, $stage)->whereBetween('created_at', [$from, $to . ' 23:59:59'])->count();
            }
        }
        return response()->streamDownload(function () use ($funnel) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Stage', 'Count']);
            foreach ($funnel as $stage => $count) {
                fputcsv($handle, [ucfirst(str_replace('_', ' ', $stage)), $count]);
            }
            fclose($handle);
        }, 'conversion-funnel.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
