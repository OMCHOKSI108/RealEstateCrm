<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait RecommendGoals
{
    /**
     * Recommend goals based on current KPI data.
     */
    public function recommendGoals(array $currentMetrics): array
    {
        $context = '';
        foreach ($currentMetrics as $key => $value) {
            $context .= ucwords(str_replace('_', ' ', $key)) . ": {$value}\n";
        }
        $system = "You are a " . self::modeLabel() . " business coach. Based on the current business metrics, recommend specific, measurable KPI goals. Return ONLY valid JSON with this exact structure:\n\n{\"analysis\": \"2-3 sentences assessing current performance and growth strategy\", \"goals\": [{\"metric\": \"deals_closed\", \"target_value\": 5, \"period\": \"monthly\", \"reason\": \"brief reason\"}, ...]}\n\nRules:\n- metric MUST be one of: deals_closed, revenue_earned, leads_generated, activities_logged, calls_made, offers_sent\n- period MUST be one of: weekly, monthly, quarterly\n- target_value must be a realistic positive number\n- Recommend 3-5 goals total, mix of monthly and quarterly\n- For revenue_earned, target_value is in dollars (no formatting)\n- Use realistic targets for a wholesaling operation\n- Output ONLY the JSON object, nothing else";
        $response = $this->provider->chat($system, "Current Business Metrics:\n{$context}\nRecommend goals as JSON:", ['temperature' => 0.5, 'max_tokens' => 1000]);
        $validMetrics = [\App\Support\Constants::ENUM_DEALS_CLOSED, \App\Support\Constants::ENUM_REVENUE_EARNED, \App\Support\Constants::ENUM_LEADS_GENERATED, \App\Support\Constants::ENUM_ACTIVITIES_LOGGED, \App\Support\Constants::ENUM_CALLS_MADE, \App\Support\Constants::ENUM_OFFERS_SENT];
        $validPeriods = [\App\Support\Constants::ENUM_WEEKLY, \App\Support\Constants::ENUM_MONTHLY, \App\Support\Constants::ENUM_QUARTERLY];
        $parsed = $this->extractJsonObject($response, \App\Support\Constants::ENUM_GOALS);
        if (is_array($parsed) && isset($parsed[\App\Support\Constants::ENUM_GOALS]) && is_array($parsed[\App\Support\Constants::ENUM_GOALS])) {
            $goals = array_filter(array_map(function ($g) use ($validMetrics, $validPeriods) {
                $metric = $g[\App\Support\Constants::ENUM_METRIC] ?? '';
                $period = $g['period'] ?? \App\Support\Constants::ENUM_MONTHLY;
                if (!in_array($metric, $validMetrics, true)) {
                    return null;
                }
                if (!in_array($period, $validPeriods, true)) {
                    $period = \App\Support\Constants::ENUM_MONTHLY;
                }
                return [\App\Support\Constants::ENUM_METRIC => $metric, 'target_value' => max(1, (float) ($g['target_value'] ?? 1)), 'period' => $period, 'reason' => $g['reason'] ?? ''];
            }, $parsed[\App\Support\Constants::ENUM_GOALS]));
            return ['analysis' => $parsed['analysis'] ?? '', \App\Support\Constants::ENUM_GOALS => array_values($goals)];
        }
        return ['analysis' => $response, \App\Support\Constants::ENUM_GOALS => []];
    }
}
