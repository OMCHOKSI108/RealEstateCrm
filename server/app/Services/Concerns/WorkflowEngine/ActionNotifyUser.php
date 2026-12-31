<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionNotifyUser
{
    /**
     * Action: Send a database notification to a user.
     */
    protected function actionNotifyUser(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $userId = $config['user_id'] ?? $model->agent_id ?? null;
        $message = $this->replaceMergeFields($config['message'] ?? 'Workflow notification', $model);
        if (!$userId) {
            return 'No user to notify';
        }
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return "User #{$userId} not found";
        }
        // Create a simple database notification
        $user->notify(new \App\Notifications\WorkflowNotification($message, $model));
        return "Notification sent to {$user->name}";
    }
}
