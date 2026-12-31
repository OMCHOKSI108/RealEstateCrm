<?php

namespace App\Services\Concerns\AiService;

trait AnalyzeCampaign
{
    public function analyzeCampaign(array $campaignData): string
    {
        return $this->insights()->analyzeCampaign($campaignData);
    }
}
