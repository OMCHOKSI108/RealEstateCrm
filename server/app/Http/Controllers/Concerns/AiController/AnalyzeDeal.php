<?php

namespace App\Http\Controllers\Concerns\AiController;

trait AnalyzeDeal
{
    /**
     * POST /ai/analyze-deal
     * Analyze a deal for risk/opportunity.
     */
    public function analyzeDeal(\Illuminate\Http\Request $request)
    {
        $request->validate(['deal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $deal = \App\Models\Deal::findOrFail($request->deal_id);
        $this->authorize('view', $deal);
        return $this->runAiRequest(function () use ($ai, $deal) {
            $result = $ai->analyzeDealWithActions($deal);
            \App\Models\AiLog::record('deal_analysis', $result[\App\Support\Constants::ENUM_TEXT], ['model_type' => \App\Models\Deal::class, 'model_id' => $deal->id, 'prompt_summary' => "Deal analysis for {$deal->title}"]);
            return ['analysis' => $result[\App\Support\Constants::ENUM_TEXT], 'actions' => $result['actions'], 'lead_id' => $deal->lead_id];
        });
    }
}
