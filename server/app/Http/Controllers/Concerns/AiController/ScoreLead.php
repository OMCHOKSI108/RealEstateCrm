<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ScoreLead
{
    /**
     * POST /ai/score-lead
     * AI-enhanced motivation scoring.
     */
    public function scoreLead(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(function () use ($ai, $lead) {
            $scoring = $ai->scoreLeadMotivation($lead);
            \App\Models\AiLog::record('score', json_encode($scoring), ['model_type' => \App\Models\Lead::class, 'model_id' => $lead->id, 'prompt_summary' => "AI score for {$lead->full_name}", 'metadata' => ['score' => $scoring['score'], 'confidence' => $scoring['confidence']]]);
            return ['scoring' => $scoring];
        });
    }
}
