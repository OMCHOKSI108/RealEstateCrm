<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait ToggleAi
{
    /**
     * Enable or disable AI features.
     */
    public function toggleAi()
    {
        $tenant = auth()->user()->tenant;
        $tenant->update(['ai_enabled' => !$tenant->ai_enabled]);
        \App\Models\AuditLog::log('settings.ai_toggled', $tenant);
        $status = $tenant->ai_enabled ? \App\Support\Constants::ENUM_ENABLED : \App\Support\Constants::ENUM_DISABLED;
        return redirect()->route('settings.index', ['tab' => 'ai'])->with('success', "AI features {$status}.");
    }
}
