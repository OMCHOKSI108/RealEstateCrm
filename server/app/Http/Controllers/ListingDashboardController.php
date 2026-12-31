<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Showing;
use App\Services\BusinessModeService;
use Illuminate\Http\Request;
class ListingDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $listingStages = [\App\Support\Constants::ENUM_LISTING_AGREEMENT, \App\Support\Constants::ENUM_ACTIVE_LISTING, \App\Support\Constants::ENUM_SHOWING, \App\Support\Constants::ENUM_OFFER_RECEIVED];
        $query = Deal::with(['lead.property', \App\Support\Constants::ENUM_AGENT])->whereIn('stage', $listingStages);
        if (!$user->isAdmin()) {
            $query->where('agent_id', $user->id);
        }
        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }
        if ($request->filled(\App\Support\Constants::ENUM_AGENT)) {
            $query->where('agent_id', $request->agent);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhereHas('lead.property', fn($pq) => $pq->where('address', 'like', "%{$search}%"));
            });
        }
        $listings = (clone $query)->latest('stage_changed_at')->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        // KPIs
        $activeCount = (clone $query)->count();
        $avgDom = (clone $query)->whereNotNull('days_on_market')->avg('days_on_market');
        $totalVolume = (clone $query)->whereHas('lead.property', fn($q) => $q->whereNotNull(\App\Support\Constants::ENUM_LIST_PRICE))->get()->sum(fn($deal) => $deal->lead?->property?->list_price ?? 0);
        $showingsThisWeek = 0;
        $pendingOffers = 0;
        if (class_exists(Showing::class)) {
            $showingsQuery = Showing::where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_SCHEDULED)->whereBetween('showing_date', [now()->startOfWeek(), now()->endOfWeek()]);
            if (!$user->isAdmin()) {
                $showingsQuery->where('agent_id', $user->id);
            }
            $showingsThisWeek = $showingsQuery->count();
        }
        if (class_exists(\App\Models\DealOffer::class)) {
            try {
                $offerQuery = \App\Models\DealOffer::where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_PENDING);
                if (!$user->isAdmin()) {
                    $dealIds = Deal::where('agent_id', $user->id)->pluck('id');
                    $offerQuery->whereIn('deal_id', $dealIds);
                }
                $pendingOffers = $offerQuery->count();
            } catch (\Exception $e) {
                $pendingOffers = 0;
            }
        }
        $stages = BusinessModeService::getStages();
        $listingStageLabels = collect($listingStages)->mapWithKeys(fn($s) => [$s => BusinessModeService::getStageLabel($s)]);
        $agents = collect();
        if ($user->isAdmin()) {
            $agents = \App\Models\User::where('tenant_id', $user->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        }
        return view('listings.index', compact('listings', 'activeCount', 'avgDom', 'totalVolume', 'showingsThisWeek', 'pendingOffers', 'listingStageLabels', 'agents'));
    }
}
