<?php

namespace App\Services\Concerns\AiService;

trait GenerateGoalForecast
{
    public function generateGoalForecast(array $kpiData): string
    {
        return $this->insights()->generateGoalForecast($kpiData);
    }
}
