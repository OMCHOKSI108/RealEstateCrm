<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RefreshManualSnapshotState
{
    public function refreshManualSnapshotState(\App\Models\SystemSnapshot $snapshot): \App\Models\SystemSnapshot
    {
        $this->ensureSchemaReady();
        $snapshot = \App\Models\SystemSnapshot::withoutGlobalScopes()->findOrFail($snapshot->getKey());
        $this->markStaleManualSnapshotAsFailed($snapshot);
        return $snapshot->fresh();
    }
}
