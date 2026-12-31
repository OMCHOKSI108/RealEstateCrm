<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Export
{
    public function export(\Illuminate\Http\Request $request)
    {
        $this->authorize('export', \App\Models\Lead::class);
        $query = \App\Models\Lead::with(\App\Support\Constants::ENUM_AGENT);
        if (auth()->user()->isAgent()) {
            $query->where('agent_id', auth()->id());
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")->orWhere(\App\Support\Constants::ENUM_EMAIL, 'like', "%{$search}%");
            });
        }
        if ($request->filled('source')) {
            $query->where('lead_source', $request->source);
        }
        if ($request->filled(\App\Support\Constants::ENUM_STATUS)) {
            $query->where(\App\Support\Constants::ENUM_STATUS, $request->status);
        }
        if ($request->filled('temperature')) {
            $query->where('temperature', $request->temperature);
        }
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }
        if ($request->filled('stacked') && $request->stacked) {
            $query->has('lists', '>=', 2)->orderByDesc('motivation_score');
        }
        if ($request->filled('dnc')) {
            $query->where(\App\Support\Constants::ENUM_DO_NOT_CONTACT, true);
        }
        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [__('First Name'), __('Last Name'), __('Phone'), __('Email'), __('Source'), __('Status'), __('Temperature'), __('Score'), __('Agent'), __('Created Date')]);
            foreach ($query->with(\App\Support\Constants::ENUM_AGENT)->latest()->cursor() as $lead) {
                fputcsv($handle, [$lead->first_name, $lead->last_name, $lead->phone, $lead->email, ucwords(str_replace('_', ' ', $lead->lead_source)), ucwords(str_replace('_', ' ', $lead->status)), ucfirst($lead->temperature), $lead->motivation_score, $lead->agent->name ?? '', $lead->created_at?->format('Y-m-d')]);
            }
            fclose($handle);
        }, 'leads-export-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
