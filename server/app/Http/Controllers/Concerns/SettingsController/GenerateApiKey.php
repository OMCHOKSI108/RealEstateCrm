<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait GenerateApiKey
{
    /**
     * Generate or regenerate the tenant API key.
     */
    public function generateApiKey()
    {
        $tenant = auth()->user()->tenant;
        $tenant->update(['api_key' => bin2hex(random_bytes(32)), 'api_enabled' => true]);
        \App\Models\AuditLog::log('settings.api_key_generated', $tenant);
        return redirect()->route('settings.index', ['tab' => \App\Support\Constants::ENUM_API])->with('success', 'API key generated successfully.');
    }
}
