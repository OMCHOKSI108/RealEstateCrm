<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait PipelineHealth
{
    public function pipelineHealth(array $metrics): string
    {
        $metricsText = implode("\n", $metrics);
        $system = "You are a " . self::modeLabel() . " operations analyst reviewing pipeline health. Analyze the pipeline metrics and provide a structured assessment. Format your response EXACTLY as:\n\n**Pipeline Score:** X/10 (with one-sentence justification)\n\n**Top Concern:** (the single biggest issue that needs attention)\n\n**Top Opportunity:** (the single biggest growth opportunity)\n\n**Action Items:**\n1. [URGENT/IMPORTANT/ROUTINE] specific action\n2. [URGENT/IMPORTANT/ROUTINE] specific action\n3. [URGENT/IMPORTANT/ROUTINE] specific action\n\n**Stage-by-Stage Assessment:**\n- one line per stage\n\nOutput ONLY the assessment - no introductions or preamble.";
        return $this->provider->chat($system, "Pipeline Metrics:\n{$metricsText}\n\nProvide the pipeline health assessment:", ['temperature' => 0.4, 'max_tokens' => 1200]);
    }
}
