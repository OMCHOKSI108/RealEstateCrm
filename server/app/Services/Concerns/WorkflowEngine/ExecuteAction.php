<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ExecuteAction
{
    /**
     * Execute an action step.
     */
    public function executeAction(\App\Models\WorkflowStep $step, \Illuminate\Database\Eloquent\Model $model): string
    {
        $config = $step->config ?? [];
        switch ($step->action_type) {
            case 'send_email':
                return $this->actionSendEmail($config, $model);
            case 'send_sms':
                return $this->actionSendSms($config, $model);
            case \App\Support\Constants::ENUM_CREATE_TASK:
                return $this->actionCreateTask($config, $model);
            case 'update_field':
                return $this->actionUpdateField($config, $model);
            case 'assign_agent':
                return $this->actionAssignAgent($config, $model);
            case 'add_tag':
                return $this->actionAddTag($config, $model);
            case 'notify_user':
                return $this->actionNotifyUser($config, $model);
            case 'webhook':
                return $this->actionWebhook($config, $model);
            case 'ai_qualify_lead':
                return $this->actionAiQualifyLead($config, $model);
            default:
                return "Unknown action type: {$step->action_type}";
        }
    }
}
