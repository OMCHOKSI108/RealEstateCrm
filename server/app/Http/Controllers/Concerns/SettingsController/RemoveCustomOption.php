<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait RemoveCustomOption
{
    public function removeCustomOption(\Illuminate\Http\Request $request)
    {
        $request->validate(['field_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'slug' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        $tenant = auth()->user()->tenant;
        $removed = \App\Services\CustomFieldService::removeOption($request->field_type, $request->slug, $tenant);
        if (!$removed) {
            return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('error', 'System defaults cannot be removed.');
        }
        \App\Models\AuditLog::log('settings.custom_option_removed', $tenant);
        return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('success', 'Custom option removed.');
    }
}
