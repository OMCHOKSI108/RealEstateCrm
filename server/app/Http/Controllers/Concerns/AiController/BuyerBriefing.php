<?php

namespace App\Http\Controllers\Concerns\AiController;

trait BuyerBriefing
{
    public function buyerBriefing(\Illuminate\Http\Request $request)
    {
        $request->validate(['buyer_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        if (!auth()->user()->tenant->ai_briefings_enabled) {
            return response()->json(['error' => \App\Support\Constants::ENUM_DISABLED], 422);
        }
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $buyer = \App\Models\Buyer::with(['dealMatches.deal.lead'])->findOrFail($request->buyer_id);
        $this->authorize('view', $buyer);
        $cacheKey = "tenant." . auth()->user()->tenant_id . ".briefing.buyer.{$buyer->id}";
        if (!$request->has('refresh')) {
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($cached && is_array($cached)) {
                return response()->json(['success' => true, 'briefing' => $cached['briefing'], 'links' => $cached['links'] ?? [], 'cached' => true]);
            }
        }
        return $this->runAiRequest(function () use ($ai, $buyer, $cacheKey) {
            $briefing = $ai->buyerBriefing($buyer);
            $links = [];
            foreach ($buyer->dealMatches->sortByDesc('match_score')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_3']) as $match) {
                if ($match->deal) {
                    $links[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_DEAL, \App\Support\Constants::ENUM_LABEL => $match->deal->title, 'stage' => \App\Models\Deal::stageLabel($match->deal->stage), 'score' => $match->match_score, 'url' => url("/pipeline/{$match->deal_id}"), \App\Support\Constants::ENUM_LEAD => $match->deal->lead ? $match->deal->lead->full_name : null];
                }
            }
            $data = ['briefing' => $briefing, 'links' => $links];
            \Illuminate\Support\Facades\Cache::put($cacheKey, $data, now()->addHours(3));
            return $data + ['cached' => false];
        });
    }
}
