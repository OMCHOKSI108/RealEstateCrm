<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateLeadSourceCosts
{
    public function updateLeadSourceCosts(\Illuminate\Http\Request $request)
    {
        $request->validate(['costs' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_bb8db8f4'], 'costs.*' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084']]);
        $tenantId = auth()->user()->tenant_id;
        foreach ($request->costs as $source => $budget) {
            \App\Models\LeadSourceCost::updateOrCreate(['tenant_id' => $tenantId, 'lead_source' => $source], ['monthly_budget' => $budget ?? 0]);
        }
        \App\Models\AuditLog::log('settings.lead_source_costs_updated');
        return redirect()->route('settings.index', ['tab' => 'lead-costs'])->with('success', 'Lead source costs updated.');
    }
}
