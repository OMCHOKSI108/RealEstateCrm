<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait GenerateCampaignPlan
{
    public function generateCampaignPlan(string $name, string $type, ?float $budget = null): string
    {
        $context = "Campaign: {$name}\nType: " . str_replace('_', ' ', $type) . "\n";
        if ($budget) {
            $context .= "Budget: " . $this->fmt($budget) . "\n";
        }
        $system = "You are a " . self::modeLabel() . " marketing strategist. Write a campaign plan/description for the Notes field. Include: campaign objectives, target audience, key messaging themes, success metrics to track, and timeline recommendations. Tailor advice to the specific campaign type (direct mail, PPC, cold calling, etc.). 150-200 words. Output ONLY the plan - no preamble.";
        return $this->provider->chat($system, $context . "\nWrite the campaign plan:", ['temperature' => 0.5, 'max_tokens' => 600]);
    }
}
