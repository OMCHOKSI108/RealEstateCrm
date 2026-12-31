<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionSendSms
{
    /**
     * Action: Send an SMS via SmsService.
     */
    protected function actionSendSms(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $to = $config['to'] ?? $model->phone ?? null;
        $message = $this->replaceMergeFields($config['message'] ?? '', $model);
        if (!$to) {
            return 'No phone number available';
        }
        try {
            $smsService = app(\App\Services\SmsService::class);
            $smsService->send($to, $message);
            return "SMS sent to {$to}";
        } catch (\Throwable $e) {
            throw new \RuntimeException("SMS send failed: {$e->getMessage()}");
        }
    }
}
