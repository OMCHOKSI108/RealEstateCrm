<?php

namespace App\Http\Controllers\Concerns\DealController;

trait Export
{
    public function export(\Illuminate\Http\Request $request)
    {
        $this->authorize('export', \App\Models\Deal::class);
        $query = \App\Models\Deal::with([\App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_AGENT]);
        if (auth()->user()->isAgent()) {
            $query->where('agent_id', auth()->id());
        }
        if ($request->filled(\App\Support\Constants::ENUM_AGENT)) {
            $query->where('agent_id', $request->agent);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhereHas(\App\Support\Constants::ENUM_LEAD, function ($lq) use ($search) {
                    $lq->where(function ($inner) use ($search) {
                        $inner->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%");
                    });
                });
            });
        }
        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            $terms = \App\Services\BusinessModeService::getTerminology();
            $feeColumn = \App\Services\BusinessModeService::getDashboardKpiConfig()['fee_column'];
            fputcsv($handle, [__('Title'), __('Lead Name'), __('Stage'), __('Contract Price'), $terms['money_label'], __('Agent'), __('Days in Stage'), __('Created Date')]);
            foreach ($query->with([\App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_AGENT])->latest()->cursor() as $deal) {
                $daysInStage = $deal->stage_changed_at ? (int) now()->diffInDays($deal->stage_changed_at, true) : '';
                fputcsv($handle, [$deal->title, $deal->lead ? $deal->lead->first_name . ' ' . $deal->lead->last_name : '', \App\Models\Deal::stageLabel($deal->stage), $deal->contract_price, $deal->{$feeColumn}, $deal->agent->name ?? '', $daysInStage, $deal->created_at?->format('Y-m-d')]);
            }
            fclose($handle);
        }, 'deals-export-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
