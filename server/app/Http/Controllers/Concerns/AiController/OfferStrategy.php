<?php

namespace App\Http\Controllers\Concerns\AiController;

trait OfferStrategy
{
    // ── Feature 1: Property Offer Strategy ──────────────────────
    public function offerStrategy(\Illuminate\Http\Request $request)
    {
        $request->validate(['property_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $property = \App\Models\Property::findOrFail($request->property_id);
        $this->authorize('view', $property);
        return $this->runAiRequest(fn() => ['strategy' => $ai->suggestOfferStrategy($property)]);
    }
}
