<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetFinancingTypes
{
    // ─── Offer Management Helpers ───────────────────────────
    public static function getFinancingTypes(): array
    {
        return [\App\Support\Constants::ENUM_CASH => __('Cash'), \App\Support\Constants::ENUM_CONVENTIONAL => __('Conventional'), \App\Support\Constants::ENUM_FHA => __('FHA'), \App\Support\Constants::ENUM_VA => __('VA'), \App\Support\Constants::ENUM_OTHER => __('Other')];
    }
}
