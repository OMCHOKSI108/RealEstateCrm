<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionCreateTask
{
    /**
     * Action: Create a task linked to the model.
     */
    protected function actionCreateTask(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $tenantId = $model->tenant_id ?? null;
        $title = $this->replaceMergeFields($config['title'] ?? 'Workflow Task', $model);
        $description = $this->replaceMergeFields($config['description'] ?? '', $model);
        $dueInDays = (int) ($config['due_in_days'] ?? 1);
        $taskData = ['tenant_id' => $tenantId, 'title' => $title, 'due_date' => now()->addDays($dueInDays), 'is_completed' => false];
        // Link to lead if applicable
        if ($model instanceof \App\Models\Lead) {
            $taskData['lead_id'] = $model->id;
            $taskData['agent_id'] = $model->agent_id;
        } elseif ($model instanceof \App\Models\Deal) {
            $taskData['lead_id'] = $model->lead_id;
            $taskData['agent_id'] = $model->agent_id;
        }
        $task = \App\Models\Task::create($taskData);
        return "Task created: #{$task->id} - {$title}";
    }
}
