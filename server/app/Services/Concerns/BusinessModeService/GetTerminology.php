<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetTerminology
{
    // ─── Terminology ─────────────────────────────────────────
    public static function getTerminology(?\App\Models\Tenant $tenant = null): array
    {
        if (self::isRealEstate($tenant)) {
            return ['money_label' => __('Commission'), 'money_field' => 'total_commission', 'buyer_label' => __('Clients'), 'buyer_singular' => __('Client'), 'seller_label' => __('Sellers'), 'pipeline_label' => __('Transactions'), 'deal_label' => __('Transaction'), 'fee_label' => __('in commission')];
        }
        return ['money_label' => __('Assignment Fee'), 'money_field' => 'assignment_fee', 'buyer_label' => __('Buyers'), 'buyer_singular' => __('Buyer'), 'seller_label' => __('Sellers'), 'pipeline_label' => __('Pipeline'), 'deal_label' => __('Deal'), 'fee_label' => __('in fees')];
    }
}
