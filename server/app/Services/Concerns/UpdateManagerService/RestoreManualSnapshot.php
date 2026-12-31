<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestoreManualSnapshot
{
    public function restoreManualSnapshot(\App\Models\SystemSnapshot $snapshot, ?callable $progress = null): \App\Models\SystemSnapshot
    {
        $this->beginLongRunningOperation();
        $this->ensureSchemaReady();
        $notify = function (string $step) use ($progress): void {
            if ($progress !== null) {
                $progress($step);
            }
        };
        if (!$this->hasManualSnapshot($snapshot)) {
            throw new \RuntimeException('This manual recovery snapshot is not available to restore.');
        }
        $notify('validate');
        $restoreStageRoot = $this->makeRestoreStageRoot();
        $protectiveBackupFilename = null;
        try {
            $zip = new \ZipArchive();
            if ($zip->open((string) $snapshot->snapshot_archive_path) !== true) {
                throw new \RuntimeException('Unable to open the manual recovery snapshot archive.');
            }
            if (!$this->extractZipSafely($zip, $restoreStageRoot)) {
                $zip->close();
                throw new \RuntimeException('The manual recovery snapshot archive has an invalid or unsafe directory structure.');
            }
            $zip->close();
            $snapshotRoot = $this->resolvePackageRoot($restoreStageRoot);
            $paths = $this->readStandaloneSnapshotPaths($snapshot);
            $installRoot = $this->installRoot();
            $this->assertSnapshotPathsExist($snapshotRoot, $paths);
            $this->assertRestoreTargetsWritable($paths, $installRoot);
            $notify('backup');
            $protectiveBackupFilename = $this->createBackup();
            $notify('maintenance');
            \Illuminate\Support\Facades\Artisan::call('down');
            $notify('database');
            $this->restoreDatabaseBackup((string) $snapshot->backup_filename);
            $notify('files');
            $this->restorePathsIntoInstallSafely($snapshotRoot, $paths, $installRoot, 'the manual recovery snapshot');
            $notify('post_restore');
            $this->runPostRestoreMaintenance();
            $snapshot->forceFill(['restored_at' => now(), \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_RESTORED, 'summary' => 'Manual recovery snapshot restored successfully. Changes made after this snapshot was created were replaced.', 'error_message' => null])->save();
            $notify('done');
        } catch (\Throwable $exception) {
            $message = $exception->getMessage();
            if ($protectiveBackupFilename !== null) {
                $notify('rollback');
                try {
                    $this->restoreDatabaseBackup($protectiveBackupFilename);
                    $message = 'Manual recovery snapshot restore was aborted before completion. The live CRM was returned to its pre-restore state. Original error: ' . $message;
                } catch (\Throwable $rollbackException) {
                    $message = 'Manual recovery snapshot restore failed and the pre-restore database rollback also failed. Original error: ' . $message . ' Rollback error: ' . $rollbackException->getMessage();
                }
            }
            $snapshot->forceFill([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'summary' => 'Manual recovery snapshot restore failed before completion. The live CRM was kept on its pre-restore state.', 'error_message' => $message])->save();
            throw new \RuntimeException($message, 0, $exception);
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($restoreStageRoot);
            try {
                \Illuminate\Support\Facades\Artisan::call('up');
            } catch (\Throwable) {
            }
        }
        return $snapshot->fresh();
    }
}
