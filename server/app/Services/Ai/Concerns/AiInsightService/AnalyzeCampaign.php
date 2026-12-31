<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AnalyzeCampaign
{
    /**
     * Analyze campaign performance and suggest optimizations.
     */
    public function analyzeCampaign(array $campaignData): string
    {
        $context = '';
        foreach ($campaignData as $key => $value) {
            $context .= ucwords(str_replace('_', ' ', $key)) . ": {$value}\n";
        }
        $system = "You are a real estate marketing analyst specializing in " . self::modeLabel() . " campaigns. Analyze the campaign performance data and provide actionable insights. Format your response EXACTLY as:\n\n**Performance Grade:** A/B/C/D/F (with one-sentence justification)\n\n**What's Working:**\n- bullet points of positive signals\n\n**Areas for Improvement:**\n- bullet points with specific, actionable suggestions\n\n**ROI Analysis:**\n- Cost efficiency assessment\n- Comparison to industry benchmarks\n\n**Recommendations:**\n1. [HIGH PRIORITY] specific action\n2. [MEDIUM PRIORITY] specific action\n3. [LOW PRIORITY] specific action\n\n**Budget Recommendation:**\n- Whether to increase, maintain, or decrease budget with reasoning\n\nBe specific to " . self::modeLabel() . ". Output ONLY the analysis.";
        return $this->provider->chat($system, "Campaign Data:\n{$context}\nAnalyze this campaign:", ['temperature' => 0.4, 'max_tokens' => 1200]);
    }
}
