<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DealStageAdvice
{
    // ── Feature 4: Deal Stage Advisor ──────────────────────
    public function dealStageAdvice(\Illuminate\Http\Request $request)
    {
        $request->validate(['deal_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $deal = \App\Models\Deal::findOrFail($request->deal_id);
        $this->authorize('view', $deal);
        return $this->runAiRequest(function () use ($ai, $deal) {
            $result = $ai->adviseDealStageWithActions($deal);
            \App\Models\AiLog::record('stage_advice', $result[\App\Support\Constants::ENUM_TEXT], ['model_type' => \App\Models\Deal::class, 'model_id' => $deal->id, 'prompt_summary' => "Stage advice for {$deal->title} ({$deal->stage})"]);
            return ['advice' => $result[\App\Support\Constants::ENUM_TEXT], 'actions' => $result['actions'], 'lead_id' => $deal->lead_id];
        });
    }
}
