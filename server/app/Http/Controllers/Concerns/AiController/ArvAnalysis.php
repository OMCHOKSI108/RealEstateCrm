<?php

namespace App\Http\Controllers\Concerns\AiController;

trait ArvAnalysis
{
    // ── ARV Analysis (Comps Worksheet) ──────────────────────
    public function arvAnalysis(\Illuminate\Http\Request $request)
    {
        $request->validate(['property_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $property = \App\Models\Property::findOrFail($request->property_id);
        $this->authorize('view', $property);
        $comps = \App\Models\ComparableSale::where('property_id', $property->id)->get()->toArray();
        if (empty($comps)) {
            return response()->json(['error' => __('Add at least one comparable sale before running AI analysis.')], 422);
        }
        return $this->runAiRequest(function () use ($ai, $property, $comps) {
            $analysis = $ai->analyzeArv($property, $comps);
            \App\Models\AiLog::record('arv_analysis', $analysis, ['model_type' => \App\Models\Property::class, 'model_id' => $property->id, 'prompt_summary' => "ARV analysis for {$property->address} ({$property->comparableSales->count()} comps)"]);
            return ['analysis' => $analysis];
        });
    }
}
