<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait GenerateGoalForecast
{
    public function generateGoalForecast(array $kpiData): string
    {
        $system = "You are a business analytics advisor for a " . self::modeLabel() . " company. Based on the KPI goal data provided, give a concise forecast and actionable advice. Format your response as:\n\n**Forecast:** (1-2 sentences on whether the goal will be met)\n**Key Insight:** (one data-driven observation)\n**Recommendation:** (one specific action to improve performance)\n\nBe practical and specific to " . self::modeLabel() . ". Output ONLY the analysis - no introductions.";
        $dataText = collect($kpiData)->map(fn($v, $k) => ucwords(str_replace('_', ' ', $k)) . ": {$v}")->implode("\n");
        $prompt = "Goal Data:\n{$dataText}\n\nProvide the forecast:";
        return $this->provider->chat($system, $prompt, ['temperature' => 0.4, 'max_tokens' => 400]);
    }
}
