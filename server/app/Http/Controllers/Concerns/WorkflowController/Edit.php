<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait Edit
{
    /**
     * Show the workflow editor with steps builder.
     */
    public function edit(\App\Models\Workflow $workflow)
    {
        $workflow->load('steps');
        $triggerTypes = \App\Models\Workflow::triggerTypes();
        $leadStatuses = \App\Services\CustomFieldService::getOptions('lead_status');
        $dealStages = \App\Models\Deal::stageLabels();
        $stepTypes = \App\Models\WorkflowStep::stepTypes();
        $actionTypes = \App\Models\WorkflowStep::actionTypes();
        $conditionOperators = \App\Models\WorkflowStep::conditionOperators();
        // Agents for assign_agent action
        $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->where('is_active', true)->orderBy('name')->get(['id', 'name']);
        return view('workflows.edit', compact(\App\Support\Constants::ENUM_WORKFLOW, 'triggerTypes', 'leadStatuses', 'dealStages', 'stepTypes', 'actionTypes', 'conditionOperators', 'agents'));
    }
}
