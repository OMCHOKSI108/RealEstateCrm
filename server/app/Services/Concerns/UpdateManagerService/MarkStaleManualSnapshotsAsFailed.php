<?php

namespace App\Services\Concerns\UpdateManagerService;

trait MarkStaleManualSnapshotsAsFailed
{
    public function markStaleManualSnapshotsAsFailed(?int $tenantId = null, int $staleSeconds = 180): int
    {
        if (!$this->schemaReady()) {
            return 0;
        }
        $cutoff = now()->subSeconds($staleSeconds);
        $query = \App\Models\SystemSnapshot::withoutGlobalScopes()->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_CREATING)->where('updated_at', '<', $cutoff);
        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        }
        $count = 0;
        foreach ($query->get() as $snapshot) {
            $this->markStaleManualSnapshotAsFailed($snapshot, false);
            $count++;
        }
        return $count;
    }
}
