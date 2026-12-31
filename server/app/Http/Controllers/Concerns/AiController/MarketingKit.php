<?php

namespace App\Http\Controllers\Concerns\AiController;

trait MarketingKit
{
    public function marketingKit(\Illuminate\Http\Request $request)
    {
        $request->validate(['deal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $deal = \App\Models\Deal::findOrFail($request->deal_id);
        $this->authorize('view', $deal);
        return $this->runAiRequest(function () use ($ai, $deal) {
            $drafting = new \App\Services\Ai\AiDraftingService($ai->getProvider());
            return $drafting->generateMarketingKit($deal);
        });
    }
}
