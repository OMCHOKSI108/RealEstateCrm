<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait StoreWebhook
{
    public function storeWebhook(\Illuminate\Http\Request $request)
    {
        $request->validate(['url' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_URL_MAX_500_4392cc8d'], 'secret' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_100_6e98003c'], 'events' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MIN_1_19c1201c'], 'events.*' => 'string|in:lead.created,lead.updated,lead.status_changed,deal.stage_changed,activity.logged,buyer.notified,sequence.step_executed,*', 'description' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf']]);
        \App\Models\Webhook::create(['tenant_id' => auth()->user()->tenant_id, 'url' => $request->url, 'secret' => $request->secret, 'events' => $request->events, 'description' => $request->description]);
        return redirect()->route('settings.index', ['tab' => 'webhooks'])->with('success', 'Webhook created.');
    }
}
