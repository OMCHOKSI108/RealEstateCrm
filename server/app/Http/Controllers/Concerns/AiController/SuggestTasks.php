<?php

namespace App\Http\Controllers\Concerns\AiController;

trait SuggestTasks
{
    // ── Feature 11: AI Task Suggestions ──────────────────────
    public function suggestTasks(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        $lead = \App\Models\Lead::findOrFail($request->lead_id);
        $this->authorize('view', $lead);
        try {
            $tasks = $ai->suggestTasks($lead);
            if (empty($tasks)) {
                return response()->json(['error' => 'AI could not generate task suggestions. Try again.'], 422);
            }
            return response()->json(['success' => true, 'tasks' => $tasks]);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'AI request failed: ' . $e->getMessage()], 500);
        }
    }
}
