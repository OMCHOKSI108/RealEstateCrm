<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DealBriefing
{
    public function dealBriefing(\Illuminate\Http\Request $request)
    {
        $request->validate(['deal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        if (!auth()->user()->tenant->ai_briefings_enabled) {
            return response()->json(['error' => \App\Support\Constants::ENUM_DISABLED], 422);
        }
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $deal = \App\Models\Deal::with(['lead.property', 'buyerMatches.buyer'])->findOrFail($request->deal_id);
        $this->authorize('view', $deal);
        $cacheKey = "tenant." . auth()->user()->tenant_id . ".briefing.deal.{$deal->id}";
        if (!$request->has('refresh')) {
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($cached && is_array($cached)) {
                return response()->json(['success' => true, 'briefing' => $cached['briefing'], 'links' => $cached['links'] ?? [], 'cached' => true]);
            }
        }
        return $this->runAiRequest(function () use ($ai, $deal, $cacheKey) {
            $briefing = $ai->dealBriefing($deal);
            $links = [];
            if ($deal->lead) {
                $links[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_LABEL => $deal->lead->full_name, 'temp' => $deal->lead->temperature, 'url' => url("/leads/{$deal->lead->id}")];
            }
            if ($deal->lead && $deal->lead->property) {
                $p = $deal->lead->property;
                $pricePayload = \App\Services\BusinessModeService::isRealEstate() ? [\App\Support\Constants::ENUM_LIST_PRICE => $p->list_price] : ['arv' => $p->after_repair_value];
                $links[] = array_merge([\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_PROPERTY, \App\Support\Constants::ENUM_LABEL => $p->address . ($p->city ? ", {$p->city}" : ''), 'url' => url("/leads/{$deal->lead->id}#property-details")], $pricePayload);
            }
            foreach ($deal->buyerMatches->sortByDesc('match_score')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_3']) as $match) {
                if ($match->buyer) {
                    $links[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_BUYER, \App\Support\Constants::ENUM_LABEL => $match->buyer->full_name, 'score' => $match->match_score, 'url' => url("/buyers/{$match->buyer->id}")];
                }
            }
            $data = ['briefing' => $briefing, 'links' => $links];
            \Illuminate\Support\Facades\Cache::put($cacheKey, $data, now()->addHours(3));
            return $data + ['cached' => false];
        });
    }
}
