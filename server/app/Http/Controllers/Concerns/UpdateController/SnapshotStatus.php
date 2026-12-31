<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait SnapshotStatus
{
    public function snapshotStatus(\App\Models\SystemSnapshot $snapshot, \App\Services\UpdateManagerService $updates)
    {
        return response()->json($this->snapshotPayload($updates->refreshManualSnapshotState($snapshot)));
    }
}
