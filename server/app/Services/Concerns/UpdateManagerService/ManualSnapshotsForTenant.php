<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ManualSnapshotsForTenant
{
    public function manualSnapshotsForTenant(int $tenantId, int $limit = 10)
    {
        if (!$this->schemaReady()) {
            return collect();
        }
        $this->markStaleManualSnapshotsAsFailed($tenantId);
        return \App\Models\SystemSnapshot::withoutGlobalScopes()->where('tenant_id', $tenantId)->latest()->limit($limit)->get();
    }
}
