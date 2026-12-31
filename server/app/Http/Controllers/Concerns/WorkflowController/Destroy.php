<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Destroy
{
    /**
     * Delete a workflow and all its steps/logs.
     */
    public function destroy(\App\Models\Workflow $workflow)
    {
        \App\Models\AuditLog::log('workflow.deleted', $workflow);
        $workflow->runLogs()->delete();
        $workflow->steps()->delete();
        $workflow->delete();
        return redirect()->route('workflows.index')->with('success', __('Workflow deleted successfully.'));
    }
}
