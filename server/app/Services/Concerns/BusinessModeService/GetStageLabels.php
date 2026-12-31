<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetStageLabels
{
    public static function getStageLabels(?\App\Models\Tenant $tenant = null): array
    {
        return array_map(fn($label) => __($label), self::getStages($tenant));
    }
}
