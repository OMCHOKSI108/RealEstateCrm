<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetStages
{
    // ─── Pipeline Stages ─────────────────────────────────────
    public static function getStages(?\App\Models\Tenant $tenant = null): array
    {
        return self::isRealEstate($tenant) ? self::REALESTATE_STAGES : self::WHOLESALE_STAGES;
    }
}
