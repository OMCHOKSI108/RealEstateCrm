<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShowingRequest;
use App\Models\Activity;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Showing;
use Illuminate\Http\Request;
class ShowingController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Showing::class);
        $query = Showing::with([\App\Support\Constants::ENUM_PROPERTY, \App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_AGENT]);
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
            $query->where('showing_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('showing_date', '<=', $request->to);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas(\App\Support\Constants::ENUM_PROPERTY, fn($pq) => $pq->where('address', 'like', "%{$search}%"))->orWhereHas(\App\Support\Constants::ENUM_LEAD, fn($lq) => $lq->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%"));
            });
        }
        $showings = $query->orderBy('showing_date', 'desc')->orderBy('showing_time', 'desc')->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        $agents = collect();
        if (auth()->user()->isAdmin()) {
            $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        }
        return view('showings.index', compact(\App\Support\Constants::ENUM_SHOWINGS, 'agents'));
    }
    public function create()
    {
        $this->authorize('create', Showing::class);
        $properties = Property::orderBy('address')->get(['id', 'address', 'city', 'state']);
        $leads = Lead::orderBy('first_name')->get(['id', 'first_name', 'last_name']);
        $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        return view('showings.create', compact(\App\Support\Constants::ENUM_PROPERTIES, \App\Support\Constants::ENUM_LEADS, 'agents'));
    }
    public function store(ShowingRequest $request)
    {
        $this->authorize('create', Showing::class);
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['agent_id'] = $data['agent_id'] ?? auth()->id();
        $showing = Showing::create($data);
        // Log activity on the lead if linked
        if ($showing->lead_id) {
            Activity::create(['tenant_id' => auth()->user()->tenant_id, 'lead_id' => $showing->lead_id, 'deal_id' => $showing->deal_id, 'agent_id' => auth()->id(), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_MEETING, 'subject' => __('Showing scheduled'), 'body' => __('Showing at :address on :date at :time', ['address' => $showing->property->address ?? '', \App\Support\Constants::ENUM_DATE => $showing->showing_date->format('M j, Y'), 'time' => $showing->showing_time]), 'logged_at' => now()]);
        }
        return redirect()->route('showings.show', $showing)->with('success', __('Showing scheduled successfully.'));
    }
    public function show(Showing $showing)
    {
        $this->authorize('view', $showing);
        $showing->load([\App\Support\Constants::ENUM_PROPERTY, \App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_DEAL]);
        return view('showings.show', compact(\App\Support\Constants::ENUM_SHOWING));
    }
    public function edit(Showing $showing)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $showing);
        $properties = Property::orderBy('address')->get(['id', 'address', 'city', 'state']);
        $leads = Lead::orderBy('first_name')->get(['id', 'first_name', 'last_name']);
        $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        return view('showings.edit', compact(\App\Support\Constants::ENUM_SHOWING, \App\Support\Constants::ENUM_PROPERTIES, \App\Support\Constants::ENUM_LEADS, 'agents'));
    }
    public function update(ShowingRequest $request, Showing $showing)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $showing);
        $showing->update($request->validated());
        if ($request->ajax()) {
            return response()->json(['success' => true, \App\Support\Constants::ENUM_SHOWING => $showing->fresh()]);
        }
        return redirect()->route('showings.show', $showing)->with('success', __('Showing updated successfully.'));
    }
    public function destroy(Showing $showing)
    {
        $this->authorize(\App\Support\Constants::ENUM_DELETE, $showing);
        $showing->delete();
        return redirect()->route('showings.index')->with('success', __('Showing deleted successfully.'));
    }
}
