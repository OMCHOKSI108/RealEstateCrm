<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DraftFollowUp
{
    /**
     * POST /ai/draft-followup
     * Draft a follow-up message for a lead.
     */
    public function draftFollowUp(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_SMS_EMAIL_VOICEMAIL_CALL_DIRECT_MAIL_NOTE_MEETING_97e12ab6']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        return $this->runAiRequest(fn() => ['message' => $ai->draftFollowUp($lead, $request->type)]);
    }
}
