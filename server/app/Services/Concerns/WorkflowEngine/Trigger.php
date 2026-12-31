<?php

namespace App\Services\Concerns\WorkflowEngine;

trait Trigger
{
    /**
     * Trigger all active workflows matching the given trigger type.
     * Called from event listeners, observers, or manually.
     */
    public function trigger(string $triggerType, \Illuminate\Database\Eloquent\Model $model, array $context = []): void
    {
        $tenantId = $model->tenant_id ?? ($model->tenant ? $model->tenant->id : null);
        if (!$tenantId) {
            \Illuminate\Support\Facades\Log::warning("WorkflowEngine: No tenant_id on model " . get_class($model) . " #{$model->id}");
            return;
        }
        $workflows = \App\Models\Workflow::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('is_active', true)->where('trigger_type', $triggerType)->with('steps')->get();
        foreach ($workflows as $workflow) {
            if ($this->matchesTriggerConfig($workflow, $model, $context)) {
                try {
                    $this->executeWorkflow($workflow, $model);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("WorkflowEngine: Failed executing workflow #{$workflow->id}: {$e->getMessage()}");
                }
            }
        }
    }
}
