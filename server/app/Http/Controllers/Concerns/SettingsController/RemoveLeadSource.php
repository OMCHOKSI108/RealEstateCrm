<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait RemoveLeadSource
{
    public function removeLeadSource(\Illuminate\Http\Request $request)
    {
        $request->validate(['slug' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        $tenant = auth()->user()->tenant;
        $customSources = $tenant->custom_lead_sources ?? [];
        $customSources = array_values(array_filter($customSources, function ($source) use ($request) {
            return $source['slug'] !== $request->slug;
        }));
        $tenant->update(['custom_lead_sources' => $customSources]);
        \App\Models\AuditLog::log('settings.lead_source_removed', $tenant);
        return redirect()->route('settings.index', ['tab' => 'lead-costs'])->with('success', 'Lead source removed.');
    }
}
