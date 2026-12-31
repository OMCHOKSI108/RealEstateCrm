<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetDealFields
{
    // ─── Field Visibility ────────────────────────────────────
    public static function getDealFields(?\App\Models\Tenant $tenant = null): array
    {
        if (self::isRealEstate($tenant)) {
            return ['contract_price', 'listing_commission_pct', 'buyer_commission_pct', 'total_commission', 'mls_number', 'listing_date', 'days_on_market', 'contract_date', 'closing_date', \App\Support\Constants::ENUM_NOTES];
        }
        return ['contract_price', 'assignment_fee', 'earnest_money', 'inspection_period_days', 'contract_date', 'due_diligence_end_date', 'closing_date', \App\Support\Constants::ENUM_NOTES];
    }
}
