<?php

namespace App\Http\Controllers\Concerns\LeadController;

trait Index
{
    public function index(\Illuminate\Http\Request $request)
    {
        $this->authorize('viewAny', \App\Models\Lead::class);
        $query = \App\Models\Lead::with(\App\Support\Constants::ENUM_AGENT)->withCount('lists');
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
        // Stacked leads filter
        if ($request->filled('stacked') && $request->stacked) {
            $query->has('lists', '>=', 2)->orderByDesc('motivation_score');
        }
        // DNC filter
        if ($request->filled('dnc')) {
            $query->where(\App\Support\Constants::ENUM_DO_NOT_CONTACT, true);
        }
        if ($request->filled('contact_type')) {
            $query->where('contact_type', $request->contact_type);
        }
        // Sorting
        if ($request->filled('sort')) {
            $allowedSorts = ['id', 'first_name', 'lead_source', \App\Support\Constants::ENUM_STATUS, 'temperature', 'motivation_score', 'created_at'];
            $col = $request->input('sort');
            $dir = strtolower($request->input('direction', 'asc')) === 'desc' ? 'desc' : 'asc';
            if (in_array($col, $allowedSorts)) {
                $query->reorder($col, $dir);
            }
        }
        $leads = $query->latest()->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        $agents = !auth()->user()->isAgent() ? $this->getAgents() : collect();
        return view('leads.index', compact(\App\Support\Constants::ENUM_LEADS, 'agents'));
    }
}
