<?php

namespace App\Services\Concerns\UpdateManagerService;

trait PreparedUpdateForTenant
{
    public function preparedUpdateForTenant(int $tenantId): ?\App\Models\SystemUpdate
    {
        if (!$this->schemaReady()) {
            return null;
        }
        return \App\Models\SystemUpdate::withoutGlobalScopes()->where('tenant_id', $tenantId)->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_PREPARED)->latest()->first();
    }
}
