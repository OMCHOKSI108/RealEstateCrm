<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionAiQualifyLead
{
    /**
     * Action: AI Qualify Lead — auto-set temperature via AI.
     */
    protected function actionAiQualifyLead(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        // Only works on Lead models
        if (!$model instanceof \App\Models\Lead) {
            return 'AI Qualify Lead only works on Lead models';
        }
        $tenant = \App\Models\Tenant::find($model->tenant_id);
        if (!$tenant || !$tenant->ai_enabled) {
            return 'AI not enabled for this tenant';
        }
        try {
            $aiService = new \App\Services\AiService($tenant);
            if (!$aiService->isAvailable()) {
                return 'AI service not available';
            }
            $result = $aiService->qualifyLeadForWorkflow($model);
            $newTemperature = $result['temperature'] ?? \App\Support\Constants::ENUM_WARM;
            $reasoning = $result['reasoning'] ?? '';
            $oldTemp = $model->temperature;
            $model->temperature = $newTemperature;
            $model->save();
            // Log the AI action
            \App\Models\AiLog::withoutGlobalScopes()->create(['tenant_id' => $model->tenant_id, \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_WORKFLOW_QUALIFY, 'model_type' => \App\Models\Lead::class, 'model_id' => $model->id, 'result' => "Temperature: {$newTemperature}. {$reasoning}", 'prompt_summary' => "Workflow AI qualification for {$model->first_name} {$model->last_name}"]);
            return "AI qualified lead: {$oldTemp} → {$newTemperature}. {$reasoning}";
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("AI qualify lead failed: {$e->getMessage()}");
            return "AI qualification failed: {$e->getMessage()}";
        }
    }
}
