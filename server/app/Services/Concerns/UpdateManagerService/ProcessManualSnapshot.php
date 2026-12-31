<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ProcessManualSnapshot
{
    public function processManualSnapshot(\App\Models\SystemSnapshot $snapshot, ?callable $progress = null): \App\Models\SystemSnapshot
    {
        $this->beginLongRunningOperation();
        $this->ensureSchemaReady();
        $this->ensureDirectories();
        $snapshot = \App\Models\SystemSnapshot::withoutGlobalScopes()->findOrFail($snapshot->getKey());
        try {
            $this->updateManualSnapshotProgress($snapshot, 'Creating database backup for the manual recovery snapshot.', \App\Support\Constants::ENUM_CREATING, ['error_message' => null]);
            if ($progress !== null) {
                $progress($snapshot->fresh());
            }
            $backupFilename = $this->createBackup();
            $this->updateManualSnapshotProgress($snapshot, 'Database backup created. Capturing environment snapshot.', \App\Support\Constants::ENUM_CREATING, ['backup_filename' => $backupFilename]);
            if ($progress !== null) {
                $progress($snapshot->fresh());
            }
            $envSnapshotPath = $this->snapshotStandaloneEnv($snapshot);
            $this->updateManualSnapshotProgress($snapshot, 'Environment snapshot captured. Building the recovery archive.', \App\Support\Constants::ENUM_CREATING, ['env_snapshot_path' => $envSnapshotPath]);
            if ($progress !== null) {
                $progress($snapshot->fresh());
            }
            [$snapshotArchivePath, $snapshotManifestPath] = $this->createStandaloneSnapshot($snapshot);
            $this->updateManualSnapshotProgress($snapshot, 'Manual recovery snapshot created successfully. Restore it only if you need to return to this exact point in time.', 'ready', ['snapshot_archive_path' => $snapshotArchivePath, 'snapshot_manifest_path' => $snapshotManifestPath, 'error_message' => null]);
            if ($progress !== null) {
                $progress($snapshot->fresh());
            }
        } catch (\Throwable $exception) {
            $this->updateManualSnapshotProgress($snapshot, 'Manual recovery snapshot failed before completion.', \App\Support\Constants::ENUM_FAILED, ['error_message' => $exception->getMessage()]);
            if ($progress !== null) {
                $progress($snapshot->fresh());
            }
            throw $exception;
        }
        return $snapshot->fresh();
    }
}
