<?php

namespace App\Services\Concerns\UpdateManagerService;

trait HistoryForTenant
{
    public function historyForTenant(int $tenantId, int $limit = 10)
    {
        if (!$this->schemaReady()) {
            return collect();
        }
        return \App\Models\SystemUpdate::withoutGlobalScopes()->where('tenant_id', $tenantId)->latest()->limit($limit)->get();
    }
}
