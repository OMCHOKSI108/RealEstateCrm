<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait ReorderSteps
{
    /**
     * Reorder steps via AJAX (drag and drop).
     */
    public function reorderSteps(\Illuminate\Http\Request $request, \App\Models\Workflow $workflow)
    {
        $data = $request->validate(['order' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4'], 'order.*' => 'integer|exists:workflow_steps,id']);
        foreach ($data['order'] as $position => $stepId) {
            \App\Models\WorkflowStep::where('id', $stepId)->where('workflow_id', $workflow->id)->update(['position' => $position + 1]);
        }
        return response()->json(['success' => true]);
    }
}
