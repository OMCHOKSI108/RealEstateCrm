<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait InitializeOperation
{
    private function initialize()
    {
        // Date range: Oct 1, 2025 → Mar 10, 2026 (today)
        $startDate = \Carbon\Carbon::create(2025, 10, 1);
        $endDate = \Carbon\Carbon::create(2026, 3, 10);
        return [$startDate ?? null, $endDate ?? null];
    }
}
