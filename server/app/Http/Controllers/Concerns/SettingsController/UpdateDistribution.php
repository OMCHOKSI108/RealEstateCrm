<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateDistribution
{
    public function updateDistribution(\App\Http\Requests\DistributionSettingsRequest $request)
    {
        $tenant = auth()->user()->tenant;
        $tenant->update(['distribution_method' => $request->distribution_method, 'claim_window_minutes' => $request->claim_window_minutes ?? 3, 'timezone_restriction_enabled' => $request->boolean('timezone_restriction_enabled')]);
        \App\Models\AuditLog::log('settings.distribution_updated', $tenant);
        $label = \App\Services\BusinessModeService::isRealEstate() ? 'Lead routing' : 'Distribution';
        return redirect()->route('settings.index', ['tab' => 'distribution'])->with('success', "{$label} settings updated.");
    }
}
