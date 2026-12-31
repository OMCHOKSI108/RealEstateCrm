<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Create
{
    /**
     * Show the create workflow form.
     */
    public function create()
    {
        $triggerTypes = \App\Models\Workflow::triggerTypes();
        $leadStatuses = \App\Services\CustomFieldService::getOptions('lead_status');
        $dealStages = \App\Models\Deal::stageLabels();
        return view('workflows.create', compact('triggerTypes', 'leadStatuses', 'dealStages'));
    }
}
