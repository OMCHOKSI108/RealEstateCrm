<?php

namespace App\Services\Concerns\UpdateManagerService;

trait UpdateManualSnapshotProgress
{
    private function updateManualSnapshotProgress(\App\Models\SystemSnapshot $snapshot, string $summary, string $status = \App\Support\Constants::ENUM_CREATING, array $attributes = []): void
    {
        $snapshot->forceFill(array_merge([\App\Support\Constants::ENUM_STATUS => $status, 'summary' => $summary], $attributes))->save();
    }
}
