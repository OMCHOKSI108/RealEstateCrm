<?php

namespace App\Http\Controllers\Concerns\AiController;

trait EmailSubjectLines
{
    // ── Feature 14: AI Email Subject Lines ──────────────────────
    public function emailSubjectLines(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'body' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_5000_ce4fa50e']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(fn() => ['subject_lines' => $ai->generateEmailSubjectLines($lead, $request->body)]);
    }
}
