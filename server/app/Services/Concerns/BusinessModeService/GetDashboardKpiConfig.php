<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetDashboardKpiConfig
{
    // ─── Dashboard KPI Config ────────────────────────────────
    public static function getDashboardKpiConfig(?\App\Models\Tenant $tenant = null): array
    {
        if (self::isRealEstate($tenant)) {
            return ['fee_column' => 'total_commission', 'fee_label' => __('in commission'), 'deal_label' => __('Transactions'), 'closed_label' => __('Closed')];
        }
        return ['fee_column' => 'assignment_fee', 'fee_label' => __('in fees'), 'deal_label' => __('Deals'), 'closed_label' => __('Closed Won')];
    }
}
