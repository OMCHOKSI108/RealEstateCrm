<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait ToggleApi
{
    /**
     * Enable or disable API access.
     */
    public function toggleApi()
    {
        $tenant = auth()->user()->tenant;
        $tenant->update(['api_enabled' => !$tenant->api_enabled]);
        \App\Models\AuditLog::log('settings.api_toggled', $tenant);
        $status = $tenant->api_enabled ? \App\Support\Constants::ENUM_ENABLED : \App\Support\Constants::ENUM_DISABLED;
        return redirect()->route('settings.index', ['tab' => \App\Support\Constants::ENUM_API])->with('success', "API access {$status}.");
    }
}
