<?php

namespace App\Http\Controllers\Concerns\AiController;

trait LeadSummary
{
    // ── Feature 12: AI Lead Summary ──────────────────────
    public function leadSummary(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(function () use ($ai, $lead) {
            $summary = $ai->leadSummary($lead);
            \App\Models\AiLog::record('lead_snapshot', $summary, ['model_type' => \App\Models\Lead::class, 'model_id' => $lead->id, 'prompt_summary' => "Lead summary for {$lead->full_name}"]);
            return ['summary' => $summary];
        });
    }
}
