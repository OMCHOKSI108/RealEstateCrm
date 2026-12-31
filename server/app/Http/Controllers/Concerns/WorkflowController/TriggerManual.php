<?php

namespace App\Http\Controllers\Concerns\WorkflowController;

trait TriggerManual
{
    /**
     * Manually trigger a workflow (for 'manual' trigger type).
     */
    public function triggerManual(\Illuminate\Http\Request $request, \App\Models\Workflow $workflow)
    {
        if ($workflow->trigger_type !== 'manual') {
            return response()->json(['error' => __('This workflow cannot be triggered manually.')], 422);
        }
        $data = $request->validate(['model_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN_LEAD_DEAL_43df2cb8'], 'model_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $modelClass = $data['model_type'] === \App\Support\Constants::ENUM_LEAD ? \App\Models\Lead::class : \App\Models\Deal::class;
        $model = $modelClass::find($data['model_id']);
        if (!$model) {
            return response()->json(['error' => __('Record not found.')], 404);
        }
        $engine = app(\App\Services\WorkflowEngine::class);
        $engine->executeWorkflow($workflow, $model);
        return response()->json(['success' => true, 'message' => __('Workflow triggered.')]);
    }
}
