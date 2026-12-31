<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionWebhook
{
    /**
     * Action: Send a webhook POST request.
     */
    protected function actionWebhook(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $url = $config['url'] ?? null;
        if (!$url) {
            return 'No webhook URL specified';
        }
        try {
            $payload = ['workflow_event' => true, 'model_type' => get_class($model), 'model_id' => $model->id, 'data' => $model->toArray(), 'timestamp' => now()->toIso8601String()];
            $response = \Illuminate\Support\Facades\Http::timeout(10)->post($url, $payload);
            return "Webhook sent to {$url} - Status: {$response->status()}";
        } catch (\Throwable $e) {
            throw new \RuntimeException("Webhook failed: {$e->getMessage()}");
        }
    }
}
