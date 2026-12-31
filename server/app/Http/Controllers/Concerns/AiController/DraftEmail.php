<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DraftEmail
{
    // ── AI Draft Full Email ──────────────────────
    public function draftEmail(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(function () use ($ai, $lead) {
            $body = $ai->draftFollowUp($lead, \App\Support\Constants::ENUM_EMAIL);
            $subjects = $ai->generateEmailSubjectLines($lead, $body);
            \App\Models\AiLog::record('draft_email', $body, ['model_type' => \App\Models\Lead::class, 'model_id' => $lead->id, 'prompt_summary' => "Draft email for {$lead->full_name}"]);
            return ['body' => $body, 'subject' => $subjects[0]['subject'] ?? '', 'subject_lines' => $subjects];
        });
    }
}
