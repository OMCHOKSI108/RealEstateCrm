<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait TenantHasDemoData
{
    private function tenantHasDemoData(int $tenantId): bool
    {
        return \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenantId)->exists() || \App\Models\Deal::withoutGlobalScopes()->where('tenant_id', $tenantId)->exists() || \App\Models\Buyer::withoutGlobalScopes()->where('tenant_id', $tenantId)->exists() || \App\Models\User::withoutGlobalScopes()->where('tenant_id', $tenantId)->where(\App\Support\Constants::ENUM_EMAIL, 'like', '%@demo.com')->exists();
    }
}
