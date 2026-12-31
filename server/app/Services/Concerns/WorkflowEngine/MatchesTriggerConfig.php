<?php

namespace App\Services\Concerns\WorkflowEngine;

trait MatchesTriggerConfig
{
    /**
     * Check if a workflow's trigger_config conditions are met.
     */
    protected function matchesTriggerConfig(\App\Models\Workflow $workflow, \Illuminate\Database\Eloquent\Model $model, array $context = []): bool
    {
        $config = $workflow->trigger_config ?? [];
        if (empty($config)) {
            return true;
        }
        switch ($workflow->trigger_type) {
            case 'lead.status_changed':
                if (isset($config[\App\Support\Constants::ENUM_STATUS])) {
                    $newStatus = $context['new_status'] ?? $model->status ?? null;
                    return $newStatus === $config[\App\Support\Constants::ENUM_STATUS];
                }
                return true;
            case 'deal.stage_changed':
                if (isset($config['stage'])) {
                    $newStage = $context['new_stage'] ?? $model->stage ?? null;
                    return $newStage === $config['stage'];
                }
                return true;
            case 'lead.score_above':
                if (isset($config['threshold'])) {
                    $score = $model->motivation_score ?? 0;
                    return $score >= (int) $config['threshold'];
                }
                return true;
            default:
                return true;
        }
    }
}
