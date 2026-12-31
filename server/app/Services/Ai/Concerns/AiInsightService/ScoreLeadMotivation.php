<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ScoreLeadMotivation
{
    public function scoreLeadMotivation(\App\Models\Lead $lead): array
    {
        $lead->load(['activities', \App\Support\Constants::ENUM_PROPERTY, 'lists']);
        $activities = $lead->activities->sortByDesc('logged_at')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_10'])->map(fn($activity) => "{$activity->type}: {$activity->body}")->implode("\n");
        $system = "You are a lead scoring analyst for " . self::modeLabel() . ". Analyze the lead data and activity history. Return ONLY a valid JSON object (no markdown, no code fences, no explanation) with exactly these keys: {\"score\": <0-100>, \"confidence\": \"high|medium|low\", \"factors\": [\"factor1\", \"factor2\"], \"recommendation\": \"brief action\"}. Keep factors to 3 items max, each under 15 words. Keep recommendation under 20 words. Score based on seller motivation signals.";
        $response = $this->provider->chat($system, $this->buildLeadContext($lead) . "\n\nActivity history:\n" . ($activities ?: 'No activities recorded.') . "\n\nScore this lead:", ['temperature' => 0.3, 'max_tokens' => 4096]);
        $parsed = $this->extractJsonObject($response, 'score');
        if ($parsed) {
            return ['score' => max(0, min(100, (int) $parsed['score'])), 'confidence' => $parsed['confidence'] ?? 'medium', 'factors' => $parsed['factors'] ?? [], 'recommendation' => $parsed['recommendation'] ?? ''];
        }
        // Regex fallback for truncated/malformed JSON — extract score directly
        if (preg_match('/"score"\s*:\s*(\d+)/', $response, $scoreMatch)) {
            $score = max(0, min(100, (int) $scoreMatch[1]));
            preg_match('/"confidence"\s*:\s*"(high|medium|low)"/i', $response, $confMatch);
            preg_match('/"recommendation"\s*:\s*"([^"]+)"/', $response, $recMatch);
            $factors = [];
            if (preg_match_all('/"factors"\s*:\s*\[([^\]]*)/s', $response, $fMatch)) {
                preg_match_all('/"([^"]{5,})"/', $fMatch[1], $items);
                $factors = array_slice($items[1] ?? [], 0, 5);
            }
            return ['score' => $score, 'confidence' => $confMatch[1] ?? 'medium', 'factors' => $factors ?: ['AI response was truncated'], 'recommendation' => $recMatch[1] ?? ''];
        }
        return ['score' => null, 'confidence' => 'low', 'factors' => ['Could not parse AI response'], 'recommendation' => $response];
    }
}
