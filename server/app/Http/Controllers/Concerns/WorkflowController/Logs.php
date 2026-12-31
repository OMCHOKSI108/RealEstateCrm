<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Logs
{
    /**
     * View workflow run logs.
     */
    public function logs(\App\Models\Workflow $workflow)
    {
        $query = \App\Models\WorkflowRunLog::where('workflow_id', $workflow->id)->with('step')->latest('created_at');
        if (request(\App\Support\Constants::ENUM_STATUS)) {
            $query->where(\App\Support\Constants::ENUM_STATUS, request(\App\Support\Constants::ENUM_STATUS));
        }
        $logs = $query->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        return view('workflows.logs', compact(\App\Support\Constants::ENUM_WORKFLOW, 'logs'));
    }
}
