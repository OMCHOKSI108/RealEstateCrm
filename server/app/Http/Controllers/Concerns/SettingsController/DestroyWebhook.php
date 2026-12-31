<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait DestroyWebhook
{
    public function destroyWebhook(\App\Models\Webhook $webhook)
    {
        if ($webhook->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
        $webhook->delete();
        return redirect()->route('settings.index', ['tab' => 'webhooks'])->with('success', 'Webhook deleted.');
    }
}
