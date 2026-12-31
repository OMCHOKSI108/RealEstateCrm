<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DncRiskCheck
{
    // ── Feature 9: DNC Risk Flagging ──────────────────────
    public function dncRiskCheck(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(function () use ($ai, $lead) {
            $risk = $ai->flagDncRisks($lead);
            \App\Models\AiLog::record('dnc_risk', $risk, ['model_type' => \App\Models\Lead::class, 'model_id' => $lead->id, 'prompt_summary' => "DNC risk check for {$lead->full_name}"]);
            return ['risk' => $risk];
        });
    }
}
