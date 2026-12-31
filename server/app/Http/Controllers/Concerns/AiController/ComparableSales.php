<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ComparableSales
{
    // ── Feature 13: AI Comparable Sales Analysis ──────────────────────
    public function comparableSales(\Illuminate\Http\Request $request)
    {
        $request->validate(['property_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured. Go to Settings > AI to set up.'], 422);
        }
        $property = \App\Models\Property::findOrFail($request->property_id);
        $this->authorize('view', $property);
        return $this->runAiRequest(fn() => ['analysis' => $ai->comparableSalesAnalysis($property)]);
    }
}
