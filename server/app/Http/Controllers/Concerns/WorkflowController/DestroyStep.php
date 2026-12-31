<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait DestroyStep
{
    /**
     * Delete a workflow step.
     */
    public function destroyStep(\App\Models\WorkflowStep $step)
    {
        $workflow = $step->workflow;
        // Clear references to this step from other steps
        \App\Models\WorkflowStep::where('workflow_id', $workflow->id)->where('next_step_id', $step->id)->update(['next_step_id' => null]);
        \App\Models\WorkflowStep::where('workflow_id', $workflow->id)->where('alt_step_id', $step->id)->update(['alt_step_id' => null]);
        $deletedPosition = $step->position;
        $step->delete();
        // Reorder remaining steps
        \App\Models\WorkflowStep::where('workflow_id', $workflow->id)->where('position', '>', $deletedPosition)->decrement('position');
        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('workflows.edit', $workflow)->with('success', __('Step removed.'));
    }
}
