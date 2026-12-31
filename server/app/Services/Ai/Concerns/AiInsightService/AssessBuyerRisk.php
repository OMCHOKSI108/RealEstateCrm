<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AssessBuyerRisk
{
    /**
     * Assess buyer risk and reliability.
     */
    public function assessBuyerRisk(array $buyerData): string
    {
        $context = '';
        foreach ($buyerData as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }
            $context .= ucwords(str_replace('_', ' ', $key)) . ": {$value}\n";
        }
        $system = "You are a " . self::modeLabel() . " disposition analyst assessing buyer reliability. Analyze the buyer's profile, verification status, and transaction history. Format your response EXACTLY as:\n\n**Reliability Score:** X/10 (with one-sentence justification)\n\n**Strengths:**\n- bullet points of positive indicators\n\n**Risk Factors:**\n- bullet points of concerns\n\n**Verification Status:**\n- POF assessment\n- Transaction history assessment\n- Overall trust level (high/medium/low)\n\n**Recommendation:**\n- Whether to prioritize this buyer for deals\n- Suggested deal types/price ranges\n- Any conditions before assigning deals\n\nBe practical and specific to " . self::modeLabel() . ". Output ONLY the assessment.";
        return $this->provider->chat($system, "Buyer Profile:\n{$context}\nAssess this buyer:", ['temperature' => 0.4, 'max_tokens' => 1000]);
    }
}
