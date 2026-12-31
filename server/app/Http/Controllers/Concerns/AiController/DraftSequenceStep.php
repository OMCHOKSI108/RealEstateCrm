<?php

namespace App\Http\Controllers\Concerns\AiController;

trait DraftSequenceStep
{
    /**
     * POST /ai/draft-sequence-step
     * Generate a message template for a drip sequence step.
     */
    public function draftSequenceStep(\Illuminate\Http\Request $request)
    {
        $request->validate(['sequence_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'step_number' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_MIN_1_8d5a9a53'], 'total_steps' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_MIN_1_8d5a9a53'], 'action_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_SMS_EMAIL_VOICEMAIL_TASK_DIRECT_MAIL_52ab2db4'], 'delay_days' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_MIN_0_7320d302'], 'previous_step' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        return $this->runAiRequest(fn() => ['message' => $ai->draftSequenceStep($request->sequence_name, $request->step_number, $request->total_steps, $request->action_type, $request->delay_days, $request->previous_step)]);
    }
}
