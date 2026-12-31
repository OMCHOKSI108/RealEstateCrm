<?php

namespace App\Services\Concerns\UpdateManagerService;

trait HasSnapshot
{
    public function hasSnapshot(\App\Models\SystemUpdate $update): bool
    {
        return filled($update->snapshot_archive_path) && \Illuminate\Support\Facades\File::exists((string) $update->snapshot_archive_path) && filled($update->backup_filename) && $this->backupService->path((string) $update->backup_filename) !== null;
    }
}
