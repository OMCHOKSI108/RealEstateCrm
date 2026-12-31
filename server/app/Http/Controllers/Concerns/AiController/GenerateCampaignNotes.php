<?php

namespace App\Http\Controllers\Concerns\AiController;

trait GenerateCampaignNotes
{
    /**
     * POST /ai/generate-campaign-notes
     * AI-generate campaign plan notes.
     */
    public function generateCampaignNotes(\Illuminate\Http\Request $request)
    {
        $request->validate(['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'budget' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_62f22527']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        return $this->runAiRequest(function () use ($ai, $request) {
            $notes = $ai->generateCampaignPlan($request->name, $request->type, $request->budget ? (float) $request->budget : null);
            return [\App\Support\Constants::ENUM_NOTES => $notes];
        });
    }
}
