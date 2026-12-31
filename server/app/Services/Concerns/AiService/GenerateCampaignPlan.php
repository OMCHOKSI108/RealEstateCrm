<?php

namespace App\Services\Concerns\AiService;

trait GenerateCampaignPlan
{
    public function generateCampaignPlan(string $name, string $type, ?float $budget = null): string
    {
        return $this->drafting()->generateCampaignPlan($name, $type, $budget);
    }
}
