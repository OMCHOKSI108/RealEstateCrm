<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ProcessDelayedSteps
{
    /**
     * Process all delayed steps that are ready to execute.
     * Called by the scheduler every minute.
     */
    public function processDelayedSteps(): int
    {
        $readyLogs = \App\Models\WorkflowRunLog::where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_WAITING)->where('scheduled_at', '<=', now())->with(['workflow.steps', 'step'])->get();
        $processed = 0;
        foreach ($readyLogs as $log) {
            if (!$log->workflow || !$log->step) {
                $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'result' => 'Missing workflow or step']);
                continue;
            }
            // Mark this delay as completed
            $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_COMPLETED, 'executed_at' => now(), 'result' => 'Delay completed']);
            // Resolve the model
            $model = null;
            if ($log->model_type && $log->model_id) {
                $class = $log->model_type;
                if (class_exists($class)) {
                    $model = $class::withoutGlobalScopes()->find($log->model_id);
                }
            }
            if (!$model) {
                $log->update(['result' => 'Delay completed, but model not found - skipping remaining steps']);
                continue;
            }
            // Continue from the step after the delay
            $allSteps = $log->workflow->steps()->orderBy('position')->get();
            $nextStep = $allSteps->where('position', '>', $log->step->position)->sortBy('position')->first();
            if ($nextStep) {
                try {
                    $this->executeFromStep($log->workflow, $nextStep, $model, $allSteps);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("WorkflowEngine: Failed resuming after delay for workflow #{$log->workflow_id}: {$e->getMessage()}");
                }
            }
            $processed++;
        }
        return $processed;
    }
}
