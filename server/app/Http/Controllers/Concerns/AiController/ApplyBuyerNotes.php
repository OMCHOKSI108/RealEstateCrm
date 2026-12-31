<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ApplyBuyerNotes
{
    /**
     * POST /ai/apply-buyer-notes
     * Append AI text to buyer notes.
     */
    public function applyBuyerNotes(\Illuminate\Http\Request $request)
    {
        $request->validate(['buyer_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        $buyer = \App\Models\Buyer::findOrFail($request->buyer_id);
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $buyer);
        $existing = $buyer->notes ?? '';
        $buyer->update([\App\Support\Constants::ENUM_NOTES => $existing ? $existing . "\n\n--- " . __('AI Generated') . " ---\n" . $request->notes : $request->notes]);
        return response()->json(['success' => true, 'message' => __('Buyer notes updated.')]);
    }
}
