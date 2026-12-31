<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ExecuteWorkflow
{
    /**
     * Execute a workflow from its first step through all sequential steps.
     */
    public function executeWorkflow(\App\Models\Workflow $workflow, \Illuminate\Database\Eloquent\Model $model): void
    {
        $steps = $workflow->steps()->orderBy('position')->get();
        if ($steps->isEmpty()) {
            return;
        }
        // Update workflow run stats
        \App\Models\Workflow::withoutGlobalScopes()->where('id', $workflow->id)->update(['last_run_at' => now(), 'run_count' => ($workflow->run_count ?? 0) + 1]);
        $this->executeFromStep($workflow, $steps->first(), $model, $steps);
    }
}
