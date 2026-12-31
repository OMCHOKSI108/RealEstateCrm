<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait UpdateStep
{
    /**
     * Update a workflow step via AJAX.
     */
    public function updateStep(\Illuminate\Http\Request $request, \App\Models\WorkflowStep $step)
    {
        $data = $request->validate([\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN_ACTION_CONDITION_DELAY_9e32f489'], 'action_type' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_REQUIRED_IF_TYPE_ACTION_STRING_IN__64ee4226'] . implode(',', array_keys(\App\Models\WorkflowStep::actionTypes())), 'config' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'delay_minutes' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_REQUIRED_IF_TYPE_DELAY_INTEGER_MIN_1_ee1dee64'], 'condition_field' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_REQUIRED_IF_TYPE_CONDITION_STRING_MAX_100_91c824ad'], 'condition_operator' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_REQUIRED_IF_TYPE_CONDITION_STRING_IN__504e5321'] . implode(',', array_keys(\App\Models\WorkflowStep::conditionOperators())), 'condition_value' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'next_step_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_EXISTS_WORKFLOW_STEPS_ID_228cad9f'], 'alt_step_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_EXISTS_WORKFLOW_STEPS_ID_228cad9f']]);
        $step->update([\App\Support\Constants::ENUM_TYPE => $data[\App\Support\Constants::ENUM_TYPE], 'action_type' => $data['action_type'] ?? null, 'config' => $data['config'] ?? null, 'delay_minutes' => $data['delay_minutes'] ?? null, 'condition_field' => $data['condition_field'] ?? null, 'condition_operator' => $data['condition_operator'] ?? null, 'condition_value' => $data['condition_value'] ?? null, 'next_step_id' => $data['next_step_id'] ?? null, 'alt_step_id' => $data['alt_step_id'] ?? null]);
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'step' => $step->fresh(), 'summary' => $step->summary]);
        }
        return redirect()->route('workflows.edit', $step->workflow)->with('success', __('Step updated.'));
    }
}
