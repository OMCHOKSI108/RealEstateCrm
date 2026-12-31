<?php

namespace App\Services\Concerns\AiService;

trait Insights
{
    private function insights(): \App\Services\Ai\AiInsightService
    {
        if (!$this->provider) {
            throw new \RuntimeException('AI provider is not configured.');
        }
        return $this->insightService ??= new \App\Services\Ai\AiInsightService($this->tenant, $this->provider);
    }
}
