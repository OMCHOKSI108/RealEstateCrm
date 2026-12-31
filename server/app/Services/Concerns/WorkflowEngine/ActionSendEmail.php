<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionSendEmail
{
    /**
     * Action: Send an email.
     */
    protected function actionSendEmail(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $to = $config['to'] ?? $model->email ?? null;
        $subject = $this->replaceMergeFields($config['subject'] ?? 'Notification', $model);
        $body = $this->replaceMergeFields($config['body'] ?? '', $model);
        if (!$to) {
            return 'No email address available';
        }
        try {
            \Illuminate\Support\Facades\Mail::raw($body, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
            return "Email sent to {$to}";
        } catch (\Throwable $e) {
            throw new \RuntimeException("Email send failed: {$e->getMessage()}");
        }
    }
}
