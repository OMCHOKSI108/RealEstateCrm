<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait StoreFromAi
{
    /**
     * Store goals from AI recommendations (AJAX).
     */
    public function storeFromAi(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403);
        }
        $data = $request->validate([\App\Support\Constants::ENUM_GOALS => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MIN_1_19c1201c'], 'goals.*.metric' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN__ef4757b9'] . implode(',', \App\Models\Goal::METRICS), 'goals.*.target_value' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_NUMERIC_MIN_1_ede77137'], 'goals.*.period' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN__ef4757b9'] . implode(',', \App\Models\Goal::PERIODS)]);
        $created = 0;
        foreach ($data[\App\Support\Constants::ENUM_GOALS] as $goalData) {
            $dates = $this->calculateDateRange($goalData['period']);
            \App\Models\Goal::create(['tenant_id' => $user->tenant_id, 'user_id' => null, \App\Support\Constants::ENUM_METRIC => $goalData[\App\Support\Constants::ENUM_METRIC], 'target_value' => $goalData['target_value'], 'period' => $goalData['period'], 'start_date' => $dates['start'], 'end_date' => $dates['end'], 'is_active' => true]);
            $created++;
        }
        return response()->json(['success' => true, 'message' => __(':count goal(s) created successfully.', ['count' => $created])]);
    }
}
