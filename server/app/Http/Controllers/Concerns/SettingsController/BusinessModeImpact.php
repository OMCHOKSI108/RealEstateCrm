<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait BusinessModeImpact
{
    /**
     * How many records currently hold a stage or status that does not exist in
     * the other business mode. Shown before a switch so the decision is made
     * against real numbers rather than an abstract warning.
     */
    private function businessModeImpact(\App\Models\Tenant $tenant): array
    {
        $current = $tenant->business_mode ?? \App\Support\Constants::ENUM_WHOLESALE;
        $target = \App\Services\BusinessModeService::oppositeMode($current);
        $targetStages = array_keys(\App\Services\BusinessModeService::getStagesForMode($target));
        $targetStatuses = array_keys(\App\Services\BusinessModeService::getLeadStatusesForMode($target));
        $deals = \Illuminate\Support\Facades\Schema::hasTable(\App\Support\Constants::ENUM_DEALS) ? \App\Models\Deal::withoutGlobalScopes()->where('tenant_id', $tenant->id)->whereNotIn('stage', $targetStages)->count() : 0;
        $leads = \Illuminate\Support\Facades\Schema::hasTable(\App\Support\Constants::ENUM_LEADS) ? \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->whereNotIn(\App\Support\Constants::ENUM_STATUS, $targetStatuses)->count() : 0;
        return ['current' => $current, 'target' => $target, \App\Support\Constants::ENUM_DEALS => $deals, \App\Support\Constants::ENUM_LEADS => $leads];
    }
}
