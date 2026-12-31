<?php

namespace App\Http\Controllers\Concerns\AiController;

trait SuggestCsvMapping
{
    // ── Feature 5: CSV Column Auto-Mapping ──────────────────────
    public function suggestCsvMapping(\Illuminate\Http\Request $request)
    {
        $request->validate(['headers' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4'], 'sample_rows' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MAX_5_aa7d9260']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        return $this->runAiRequest(fn() => ['mapping' => $ai->suggestCsvMapping($request->headers, $request->sample_rows)]);
    }
}
