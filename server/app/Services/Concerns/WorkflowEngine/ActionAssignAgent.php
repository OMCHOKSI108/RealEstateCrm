<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionAssignAgent
{
    /**
     * Action: Assign the model to an agent.
     */
    protected function actionAssignAgent(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $agentId = $config['agent_id'] ?? null;
        if (!$agentId) {
            return 'No agent_id specified';
        }
        $agent = \App\Models\User::find($agentId);
        if (!$agent) {
            return "Agent #{$agentId} not found";
        }
        if (isset($model->agent_id)) {
            $model->agent_id = $agentId;
            $model->save();
            return "Assigned to agent: {$agent->name}";
        }
        return 'Model does not support agent assignment';
    }
}
