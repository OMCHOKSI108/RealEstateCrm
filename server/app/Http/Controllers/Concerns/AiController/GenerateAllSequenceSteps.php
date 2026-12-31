<?php

namespace App\Http\Controllers\Concerns\AiController;

trait GenerateAllSequenceSteps
{
    // ── Feature 6: Bulk Sequence Template Generation ──────────────────────
    public function generateAllSequenceSteps(\Illuminate\Http\Request $request)
    {
        $request->validate(['sequence_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'steps' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MIN_1_19c1201c'], 'steps.*.action_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'steps.*.delay_days' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_MIN_0_7320d302']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        return $this->runAiRequest(fn() => ['templates' => $ai->generateAllSequenceSteps($request->sequence_name, $request->steps)]);
    }
}
