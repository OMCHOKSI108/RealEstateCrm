<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait DeleteManualSnapshot
{
    public function deleteManualSnapshot(\Illuminate\Http\Request $request, \App\Models\SystemSnapshot $snapshot, \App\Services\UpdateManagerService $updates)
    {
        try {
            $label = $snapshot->label ?: 'Manual snapshot';
            $version = $snapshot->version;
            $backupFilename = $snapshot->backup_filename;
            $updates->deleteManualSnapshot($snapshot);
            \App\Models\AuditLog::log('system.snapshot_deleted', null, null, [\App\Support\Constants::ENUM_LABEL => $label, 'version' => $version, 'backup_filename' => $backupFilename]);
            return $this->respond($request, "Deleted snapshot {$label} ({$version}).");
        } catch (\Throwable $exception) {
            return $this->respond($request, $exception->getMessage(), 'error');
        }
    }
}
