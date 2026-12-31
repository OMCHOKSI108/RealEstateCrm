<?php

namespace App\Http\Controllers\Concerns\AiController;

trait GenerateBuyerNotes
{
    /**
     * POST /ai/generate-buyer-notes
     * AI-generate buyer criteria notes.
     */
    public function generateBuyerNotes(\Illuminate\Http\Request $request)
    {
        $request->validate(['first_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'last_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'company' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'max_purchase_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_62f22527'], 'preferred_property_types' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'preferred_states' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'preferred_zip_codes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'asset_classes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        return $this->runAiRequest(function () use ($ai, $request) {
            $notes = $ai->generateBuyerCriteria($request->only(['first_name', 'last_name', 'company', 'max_purchase_price', 'preferred_property_types', 'preferred_states', 'preferred_zip_codes', 'asset_classes']));
            return [\App\Support\Constants::ENUM_NOTES => $notes];
        });
    }
}
