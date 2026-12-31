<?php

namespace App\Services\Concerns\AiService;

trait GenerateWeeklyDigest
{
    public function generateWeeklyDigest(array $kpiData): string
    {
        return $this->insights()->generateWeeklyDigest($kpiData);
    }
}
