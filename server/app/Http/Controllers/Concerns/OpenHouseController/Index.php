<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait Index
{
    public function index(\Illuminate\Http\Request $request)
    {
        $this->authorize('viewAny', \App\Models\OpenHouse::class);
        $query = \App\Models\OpenHouse::with([\App\Support\Constants::ENUM_PROPERTY, \App\Support\Constants::ENUM_AGENT]);
        if (!auth()->user()->isAdmin()) {
            $query->where('agent_id', auth()->id());
        }
        if ($request->filled(\App\Support\Constants::ENUM_STATUS)) {
            $query->where(\App\Support\Constants::ENUM_STATUS, $request->status);
        }
        if ($request->filled(\App\Support\Constants::ENUM_AGENT)) {
            $query->where('agent_id', $request->agent);
        }
        if ($request->filled('from')) {
            $query->where('event_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('event_date', '<=', $request->to);
        }
        $openHouses = $query->orderBy('event_date', 'desc')->orderBy('start_time', 'desc')->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        $agents = collect();
        if (auth()->user()->isAdmin()) {
            $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        }
        return view('open-houses.index', compact('openHouses', 'agents'));
    }
}
