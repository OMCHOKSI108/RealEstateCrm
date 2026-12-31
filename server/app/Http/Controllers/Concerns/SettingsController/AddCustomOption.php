<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait AddCustomOption
{
    public function addCustomOption(\Illuminate\Http\Request $request)
    {
        $request->validate(['field_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN__edbb9cee'] . implode(',', array_keys(\App\Services\CustomFieldService::getFieldTypes())), 'option_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e']]);
        $tenant = auth()->user()->tenant;
        $result = \App\Services\CustomFieldService::addOption($request->field_type, $request->option_name, $tenant);
        if (!$result['success']) {
            return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('error', $result['message']);
        }
        \App\Models\AuditLog::log('settings.custom_option_added', $tenant);
        return redirect()->route('settings.index', ['tab' => 'custom-fields'])->with('success', 'Custom option added.');
    }
}
