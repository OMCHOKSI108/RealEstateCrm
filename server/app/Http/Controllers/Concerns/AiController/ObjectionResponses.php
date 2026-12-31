<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ObjectionResponses
{
    // ── Feature 10: Objection Library ──────────────────────
    public function objectionResponses(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'objection' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_500_5d9eacde']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(fn() => ['responses' => $ai->generateObjectionResponses($lead, $request->objection)]);
    }
}
