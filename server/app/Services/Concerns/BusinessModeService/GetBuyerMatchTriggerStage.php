<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetBuyerMatchTriggerStage
{
    // ─── Buyer Match Trigger Stage ───────────────────────────
    public static function getBuyerMatchTriggerStage(?\App\Models\Tenant $tenant = null): string
    {
        return self::isRealEstate($tenant) ? \App\Support\Constants::ENUM_ACTIVE_LISTING : \App\Support\Constants::ENUM_DISPOSITIONS;
    }
}
