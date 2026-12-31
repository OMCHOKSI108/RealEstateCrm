<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ApplyScore
{
    /**
     * POST /ai/apply-score
     * Save an AI-generated motivation score to the lead.
     */
    public function applyScore(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'score' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_MIN_0_MAX_100_66e55e3e']]);
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
        $lead->update(['ai_motivation_score' => $request->score]);
        return response()->json(['success' => true]);
    }
}
