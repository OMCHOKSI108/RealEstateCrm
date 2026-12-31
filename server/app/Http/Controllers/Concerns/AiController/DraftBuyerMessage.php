<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DraftBuyerMessage
{
    /**
     * POST /ai/draft-buyer-message
     * Draft outreach message for a matched buyer.
     */
    public function draftBuyerMessage(\Illuminate\Http\Request $request)
    {
        $request->validate(['deal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'buyer_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $deal = \App\Models\Deal::findOrFail($request->deal_id);
        $buyer = \App\Models\Buyer::findOrFail($request->buyer_id);
        $this->authorize('view', $deal);
        $this->authorize('view', $buyer);
        return $this->runAiRequest(fn() => ['message' => $ai->draftBuyerMessage($deal, $buyer)]);
    }
}
