<?php

namespace App\Http\Controllers\Concerns\GoalController;

trait Update
{
    /**
     * Update an existing goal.
     */
    public function update(\Illuminate\Http\Request $request, \App\Models\Goal $goal)
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403);
        }
        $data = $request->validate([\App\Support\Constants::ENUM_METRIC => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN__ef4757b9'] . implode(',', \App\Models\Goal::METRICS), 'target_value' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_NUMERIC_MIN_1_ede77137'], 'period' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN__ef4757b9'] . implode(',', \App\Models\Goal::PERIODS), 'user_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_EXISTS_USERS_ID_fd3601fd'], 'is_active' => \App\Support\Constants::VALIDATION_RULES['SOMETIMES_BOOLEAN_285469f1']]);
        $dates = $this->calculateDateRange($data['period']);
        $goal->update(['user_id' => $data['user_id'] ?? null, \App\Support\Constants::ENUM_METRIC => $data[\App\Support\Constants::ENUM_METRIC], 'target_value' => $data['target_value'], 'period' => $data['period'], 'start_date' => $dates['start'], 'end_date' => $dates['end'], 'is_active' => $data['is_active'] ?? $goal->is_active]);
        return redirect()->route('goals.index')->with('success', __('Goal updated successfully.'));
    }
}
