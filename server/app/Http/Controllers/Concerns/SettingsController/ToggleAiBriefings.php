<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait ToggleAiBriefings
{
    public function toggleAiBriefings()
    {
        $tenant = auth()->user()->tenant;
        $tenant->update(['ai_briefings_enabled' => !$tenant->ai_briefings_enabled]);
        $status = $tenant->ai_briefings_enabled ? __(\App\Support\Constants::ENUM_ENABLED) : __(\App\Support\Constants::ENUM_DISABLED);
        return redirect()->route('settings.index', ['tab' => 'ai'])->with('success', __('Auto AI Briefings') . " {$status}.");
    }
}
