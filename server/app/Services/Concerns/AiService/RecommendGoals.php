<?php

namespace App\Services\Concerns\AiService;

trait RecommendGoals
{
    public function recommendGoals(array $currentMetrics): array
    {
        return $this->insights()->recommendGoals($currentMetrics);
    }
}
