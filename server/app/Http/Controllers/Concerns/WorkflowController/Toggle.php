<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Toggle
{
    /**
     * Toggle workflow active/inactive via AJAX.
     */
    public function toggle(\App\Models\Workflow $workflow)
    {
        $workflow->update(['is_active' => !$workflow->is_active]);
        \App\Models\AuditLog::log('workflow.toggled', $workflow, null, ['is_active' => $workflow->is_active]);
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'is_active' => $workflow->is_active]);
        }
        return redirect()->route('workflows.index')->with('success', __('Workflow :status.', [\App\Support\Constants::ENUM_STATUS => $workflow->is_active ? __('activated') : __('deactivated')]));
    }
}
