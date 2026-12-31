<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealBuyerMatch;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class DispositionRoomController extends Controller
{
    public function show(Deal $deal)
    {
        $this->authorize('view', $deal);
        $deal->load(['lead.property', \App\Support\Constants::ENUM_AGENT]);
        $matchesQuery = DealBuyerMatch::where('deal_id', $deal->id)->with(\App\Support\Constants::ENUM_BUYER)->orderByDesc('match_score');
        $matches = $matchesQuery->get();
        return view('deals.disposition', compact(\App\Support\Constants::ENUM_DEAL, 'matches'));
    }
    public function updateStatus(Request $request, DealBuyerMatch $match)
    {
        // Authorize via parent deal — DealBuyerMatch has no tenant_id column
        $deal = $match->deal;
        if (!$deal || $deal->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
        $this->authorize('view', $deal);
        $request->validate(['outreach_status' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_PENDING_CONTACTED_INTERESTED_PASSED_OFFERED_CLOSED_d2d1e877'], 'buyer_notes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_2000_9168dca6']]);
        $match->update(['outreach_status' => $request->outreach_status, 'buyer_notes' => $request->buyer_notes, 'last_contacted_at' => in_array($request->outreach_status, [\App\Support\Constants::ENUM_CONTACTED, \App\Support\Constants::ENUM_INTERESTED, \App\Support\Constants::ENUM_OFFERED]) ? now() : $match->last_contacted_at]);
        return response()->json(['success' => true]);
    }
    public function massOutreach(Request $request, Deal $deal)
    {
        $this->authorize('view', $deal);
        $request->validate(['channel' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_EMAIL_SMS_1841b225'], 'match_ids' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'match_ids.*' => 'integer']);
        $query = DealBuyerMatch::where('deal_id', $deal->id)->where('outreach_status', \App\Support\Constants::ENUM_PENDING)->with(\App\Support\Constants::ENUM_BUYER);
        if ($request->filled('match_ids')) {
            $query->whereIn('id', $request->match_ids);
        }
        $matches = $query->get();
        $deal->load('lead.property');
        $property = $deal->lead?->property;
        $count = 0;
        foreach ($matches as $match) {
            $buyer = $match->buyer;
            if (!$buyer) {
                continue;
            }
            if ($request->channel === \App\Support\Constants::ENUM_EMAIL && $buyer->email) {
                Mail::raw(__("Hi :name,\n\nWe have a new deal that matches your criteria: :title\n\nProperty: :address\nContract Price: :price\n\nPlease let us know if you're interested.", ['name' => $buyer->first_name, 'title' => $deal->title, 'address' => $property?->address ?? 'N/A', 'price' => $deal->contract_price ? \Fmt::currency($deal->contract_price) : 'N/A']), function ($message) use ($buyer, $deal) {
                    $message->to($buyer->email)->subject(__('New Deal Opportunity: :title', ['title' => $deal->title]));
                });
                $count++;
            } elseif ($request->channel === \App\Support\Constants::ENUM_SMS && $buyer->phone) {
                try {
                    app(SmsService::class)->send($buyer->phone, __("New deal: :title at :address. Interested? Reply YES.", ['title' => $deal->title, 'address' => $property?->address ?? 'N/A']));
                    $count++;
                } catch (\Exception $e) {
                    // Continue with other buyers
                }
            }
            $match->update(['outreach_status' => \App\Support\Constants::ENUM_CONTACTED, 'last_contacted_at' => now()]);
        }
        return response()->json(['success' => true, 'message' => __(':count buyer(s) contacted via :channel.', ['count' => $count, 'channel' => $request->channel])]);
    }
}
