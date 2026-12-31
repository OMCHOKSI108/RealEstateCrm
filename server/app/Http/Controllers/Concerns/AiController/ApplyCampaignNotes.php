<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ApplyCampaignNotes
{
    /**
     * POST /ai/apply-campaign-notes
     * Append AI text to campaign notes.
     */
    public function applyCampaignNotes(\Illuminate\Http\Request $request)
    {
        $request->validate(['campaign_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        $campaign = \App\Models\Campaign::findOrFail($request->campaign_id);
        $existing = $campaign->notes ?? '';
        $campaign->update([\App\Support\Constants::ENUM_NOTES => $existing ? $existing . "\n\n--- " . __('AI Generated') . " ---\n" . $request->notes : $request->notes]);
        return response()->json(['success' => true, 'message' => __('Campaign notes updated.')]);
    }
}
