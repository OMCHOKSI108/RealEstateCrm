<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ExplainBuyerMatch
{
    // ── Feature 7: Buyer Match Explanation ──────────────────────
    public function explainBuyerMatch(\Illuminate\Http\Request $request)
    {
        $request->validate(['deal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'buyer_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $deal = \App\Models\Deal::findOrFail($request->deal_id);
        $buyer = \App\Models\Buyer::findOrFail($request->buyer_id);
        $match = \App\Models\DealBuyerMatch::where('deal_id', $deal->id)->where('buyer_id', $buyer->id)->first();
        $this->authorize('view', $deal);
        $this->authorize('view', $buyer);
        return $this->runAiRequest(fn() => ['explanation' => $ai->explainBuyerMatch($deal, $buyer, $match)]);
    }
}
