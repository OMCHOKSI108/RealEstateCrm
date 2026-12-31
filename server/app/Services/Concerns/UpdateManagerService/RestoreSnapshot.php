<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestoreSnapshot
{
    public function restoreSnapshot(\App\Models\SystemUpdate $update): \App\Models\SystemUpdate
    {
        $this->beginLongRunningOperation();
        $this->ensureSchemaReady();
        if (!$this->hasSnapshot($update)) {
            throw new \RuntimeException('This update does not have a recovery snapshot available to restore.');
        }
        $installRoot = $this->installRoot();
        $snapshotArchivePath = (string) $update->snapshot_archive_path;
        $backupFilename = (string) $update->backup_filename;
        $restoreStageRoot = $this->makeRestoreStageRoot();
        $protectiveBackupFilename = null;
        if (!\Illuminate\Support\Facades\File::exists($snapshotArchivePath)) {
            throw new \RuntimeException('The recovery snapshot archive is no longer available on disk.');
        }
        if ($backupFilename === '' || !$this->backupService->path($backupFilename)) {
            throw new \RuntimeException('The database backup required for snapshot restore is not available.');
        }
        try {
            $zip = new \ZipArchive();
            if ($zip->open($snapshotArchivePath) !== true) {
                throw new \RuntimeException('Unable to open the recovery snapshot archive.');
            }
            if (!$this->extractZipSafely($zip, $restoreStageRoot)) {
                $zip->close();
                throw new \RuntimeException('The recovery snapshot archive has an invalid or unsafe directory structure.');
            }
            $zip->close();
            $snapshotRoot = $this->resolvePackageRoot($restoreStageRoot);
            $paths = $this->readSnapshotPaths($update);
            $this->assertSnapshotPathsExist($snapshotRoot, $paths);
            $this->assertRestoreTargetsWritable($paths, $installRoot);
            $protectiveBackupFilename = $this->createBackup();
            $this->appendLog($update, "Protective backup created before restore: {$protectiveBackupFilename}.");
            \Illuminate\Support\Facades\Artisan::call('down');
            $this->appendLog($update, 'Application entered maintenance mode for snapshot restore.');
            $this->restoreDatabaseBackup($backupFilename);
            $this->appendLog($update, "Database restored from {$backupFilename}.");
            $this->restorePathsIntoInstallSafely($snapshotRoot, $paths, $installRoot, 'the recovery snapshot');
            foreach (['optimize:clear', 'storage:link'] as $command) {
                try {
                    \Illuminate\Support\Facades\Artisan::call($command);
                    $output = trim(\Illuminate\Support\Facades\Artisan::output());
                    if ($output !== '') {
                        $this->appendLog($update, $output);
                    }
                } catch (\Throwable $exception) {
                    $this->appendLog($update, "{$command} warning: {$exception->getMessage()}");
                }
            }
            \Illuminate\Support\Facades\Artisan::call('system:doctor', ['--json' => true]);
            $doctorOutput = trim(\Illuminate\Support\Facades\Artisan::output());
            if ($doctorOutput !== '') {
                $this->appendLog($update, $doctorOutput);
            }
            $update->forceFill(['restored_at' => now(), 'restore_error_message' => null, 'restore_summary' => "Restored the recovery snapshot captured immediately before the {$update->version_to} update. Data created after {$update->snapshot_created_at?->toDateTimeString()} was discarded."])->save();
            $this->appendLog($update, 'Recovery snapshot restore completed.');
        } catch (\Throwable $exception) {
            $reverted = false;
            if ($protectiveBackupFilename !== null) {
                try {
                    $this->restoreDatabaseBackup($protectiveBackupFilename);
                    $reverted = true;
                    $this->appendLog($update, "Protective backup {$protectiveBackupFilename} restored after snapshot restore failure.");
                } catch (\Throwable $rollbackException) {
                    $this->appendLog($update, "Protective backup rollback failed: {$rollbackException->getMessage()}");
                    throw new \RuntimeException('Recovery snapshot restore failed and the pre-restore database rollback also failed. Original error: ' . $exception->getMessage() . ' Rollback error: ' . $rollbackException->getMessage(), 0, $exception);
                }
            }
            $message = $reverted ? 'Recovery snapshot restore was aborted before completion. The live CRM was returned to its pre-restore state. Original error: ' . $exception->getMessage() : $exception->getMessage();
            $update->forceFill(['restore_error_message' => $message, 'restore_summary' => 'Recovery snapshot restore failed before completion. The live CRM was kept on its pre-restore state.'])->save();
            $this->appendLog($update, "Recovery snapshot restore failed: {$message}");
            throw new \RuntimeException($message, 0, $exception);
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($restoreStageRoot);
            try {
                \Illuminate\Support\Facades\Artisan::call('up');
                $this->appendLog($update, 'Application exited maintenance mode.');
            } catch (\Throwable $exception) {
                $this->appendLog($update, "Failed to leave maintenance mode automatically: {$exception->getMessage()}");
            }
        }
        return $update->fresh();
    }
}
