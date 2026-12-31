<?php

namespace App\Services\Concerns\UpdateManagerService;

trait HasManualSnapshot
{
    public function hasManualSnapshot(\App\Models\SystemSnapshot $snapshot): bool
    {
        return filled($snapshot->snapshot_archive_path) && \Illuminate\Support\Facades\File::exists((string) $snapshot->snapshot_archive_path) && filled($snapshot->backup_filename) && $this->backupService->path((string) $snapshot->backup_filename) !== null;
    }
}
