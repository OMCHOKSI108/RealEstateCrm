<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait AddLeadSource
{
    public function addLeadSource(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_source_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e']]);
        $tenant = auth()->user()->tenant;
        $customSources = $tenant->custom_lead_sources ?? [];
        $slug = str_replace(' ', '_', strtolower(trim($request->lead_source_name)));
        // Prevent duplicates against built-in and existing custom sources
        $builtIn = array_keys(\App\Services\CustomFieldService::getDefaults('lead_source'));
        $existingSlugs = array_column($customSources, 'slug');
        if (in_array($slug, $builtIn) || in_array($slug, $existingSlugs)) {
            return redirect()->route('settings.index', ['tab' => 'lead-costs'])->with('error', 'That lead source already exists.');
        }
        $customSources[] = ['slug' => $slug, 'name' => trim($request->lead_source_name)];
        $tenant->update(['custom_lead_sources' => $customSources]);
        \App\Models\AuditLog::log('settings.lead_source_added', $tenant);
        return redirect()->route('settings.index', ['tab' => 'lead-costs'])->with('success', 'Lead source added successfully.');
    }
}
