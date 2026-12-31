<?php

namespace App\Http\Controllers\Concerns\DealController;

trait Pipeline
{
    public function pipeline(\Illuminate\Http\Request $request)
    {
        $this->authorize('viewAny', \App\Models\Deal::class);
        $query = \App\Models\Deal::with(['lead.property', \App\Support\Constants::ENUM_AGENT]);
        if (auth()->user()->isAgent()) {
            $query->where('agent_id', auth()->id());
        }
        // Filters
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
                })->orWhereHas('lead.property', function ($pq) use ($search) {
                    $pq->where('address', 'like', "%{$search}%");
                });
            });
        }
        $deals = $query->get()->groupBy('stage');
        $stages = \App\Models\Deal::stageLabels();
        // Agents for filter dropdown (admin only)
        $agents = collect();
        if (auth()->user()->isAdmin()) {
            $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_ACQUISITION_AGENT, \App\Support\Constants::ENUM_DISPOSITION_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        }
        return view('deals.pipeline', compact(\App\Support\Constants::ENUM_DEALS, 'stages', 'agents'));
    }
}
