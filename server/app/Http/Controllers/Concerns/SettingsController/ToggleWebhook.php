<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait ToggleWebhook
{
    public function toggleWebhook(\App\Models\Webhook $webhook)
    {
        if ($webhook->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
        $webhook->update(['is_active' => !$webhook->is_active, 'failure_count' => 0]);
        return redirect()->route('settings.index', ['tab' => 'webhooks'])->with('success', 'Webhook ' . ($webhook->is_active ? \App\Support\Constants::ENUM_ENABLED : \App\Support\Constants::ENUM_DISABLED) . '.');
    }
}
