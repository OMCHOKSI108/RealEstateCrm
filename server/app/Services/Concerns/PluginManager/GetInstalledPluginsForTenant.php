<?php

namespace App\Services\Concerns\PluginManager;

trait GetInstalledPluginsForTenant
{
    public function getInstalledPluginsForTenant(int $tenantId): array
    {
        return \App\Models\Plugin::withoutGlobalScopes()->where('tenant_id', $tenantId)->get()->keyBy('slug')->map(fn(\App\Models\Plugin $plugin) => $plugin->toArray())->all();
    }
}
