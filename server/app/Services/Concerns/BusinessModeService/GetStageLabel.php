<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetStageLabel
{
    public static function getStageLabel(string $stage, ?\App\Models\Tenant $tenant = null): string
    {
        $stages = self::getStages($tenant);
        return __($stages[$stage] ?? ucwords(str_replace('_', ' ', $stage)));
    }
}
