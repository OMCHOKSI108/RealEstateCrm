<?php

namespace App\Services\Concerns\UpdateManagerService;

trait DeleteManualSnapshot
{
    public function deleteManualSnapshot(\App\Models\SystemSnapshot $snapshot): void
    {
        $this->ensureSchemaReady();
        foreach ([$snapshot->snapshot_archive_path, $snapshot->snapshot_manifest_path, $snapshot->env_snapshot_path] as $path) {
            if (filled($path) && \Illuminate\Support\Facades\File::exists($path)) {
                \Illuminate\Support\Facades\File::delete($path);
            }
        }
        if (filled($snapshot->backup_filename)) {
            $backupPath = $this->backupService->path((string) $snapshot->backup_filename);
            if ($backupPath !== null && \Illuminate\Support\Facades\File::exists($backupPath)) {
                \Illuminate\Support\Facades\File::delete($backupPath);
            }
        }
        $snapshot->delete();
    }
}
