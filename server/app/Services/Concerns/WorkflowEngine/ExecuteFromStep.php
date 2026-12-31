<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ExecuteFromStep
{
    /**
     * Execute a specific step and continue to subsequent steps.
     */
    protected function executeFromStep(\App\Models\Workflow $workflow, \App\Models\WorkflowStep $step, \Illuminate\Database\Eloquent\Model $model, $allSteps = null): void
    {
        if (!$allSteps) {
            $allSteps = $workflow->steps()->orderBy('position')->get();
        }
        $currentStep = $step;
        while ($currentStep) {
            $log = \App\Models\WorkflowRunLog::create(['workflow_id' => $workflow->id, 'step_id' => $currentStep->id, 'model_type' => get_class($model), 'model_id' => $model->id, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_STARTED, 'executed_at' => now()]);
            try {
                switch ($currentStep->type) {
                    case \App\Support\Constants::ENUM_DELAY:
                        $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_WAITING, 'scheduled_at' => now()->addMinutes($currentStep->delay_minutes ?? 0), 'executed_at' => null]);
                        // Stop execution here; delayed steps are picked up by the scheduler
                        return;
                    case \App\Support\Constants::ENUM_CONDITION:
                        $result = $this->evaluateCondition($currentStep, $model);
                        $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_COMPLETED, 'result' => $result ? 'condition: true' : 'condition: false']);
                        if ($result && $currentStep->next_step_id) {
                            $currentStep = $allSteps->firstWhere('id', $currentStep->next_step_id);
                        } elseif (!$result && $currentStep->alt_step_id) {
                            $currentStep = $allSteps->firstWhere('id', $currentStep->alt_step_id);
                        } else {
                            // No branch target; move to next position
                            $currentStep = $this->getNextPositionStep($currentStep, $allSteps);
                        }
                        continue 2;
                    case \App\Support\Constants::ENUM_ACTION:
                        $actionResult = $this->executeAction($currentStep, $model);
                        $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_COMPLETED, 'result' => $actionResult]);
                        break;
                    default:
                        $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_SKIPPED, 'result' => 'Unknown step type: ' . $currentStep->type]);
                        break;
                }
            } catch (\Throwable $e) {
                $log->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'result' => \Illuminate\Support\Str::limit($e->getMessage(), 500)]);
                \Illuminate\Support\Facades\Log::error("WorkflowEngine step #{$currentStep->id} failed: {$e->getMessage()}");
            }
            // Move to next sequential step
            $currentStep = $this->getNextPositionStep($currentStep, $allSteps);
        }
    }
}
