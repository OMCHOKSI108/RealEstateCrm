<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ApplyPreparedUpdate
{
    public function applyPreparedUpdate(\App\Models\SystemUpdate $update): \App\Models\SystemUpdate
    {
        $this->beginLongRunningOperation();
        $this->ensureSchemaReady();
        if ($update->status !== \App\Support\Constants::ENUM_PREPARED) {
            throw new \RuntimeException('Only prepared updates can be applied.');
        }
        $this->ensureDirectories();
        $installRoot = $this->installRoot();
        $packageRoot = $update->stage_path;
        if (!\Illuminate\Support\Facades\File::isDirectory($packageRoot)) {
            throw new \RuntimeException('The prepared update package is no longer available on disk.');
        }
        $update->forceFill([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_APPLYING, 'error_message' => null])->save();
        $this->appendLog($update, "Starting apply for {$update->version_to}.");
        $backupFilename = null;
        try {
            \Illuminate\Support\Facades\Artisan::call('down');
            $this->appendLog($update, 'Application entered maintenance mode.');
            $backupFilename = $this->createBackup();
            $update->forceFill(['backup_filename' => $backupFilename])->save();
            $this->appendLog($update, "Created database backup {$backupFilename}.");
            $envSnapshotPath = $this->snapshotEnv($update);
            [$snapshotArchivePath, $snapshotManifestPath] = $this->createRecoverySnapshot($update);
            $update->forceFill(['env_snapshot_path' => $envSnapshotPath, 'snapshot_archive_path' => $snapshotArchivePath, 'snapshot_manifest_path' => $snapshotManifestPath, 'snapshot_created_at' => now()])->save();
            $this->appendLog($update, 'Saved .env snapshot.');
            $this->appendLog($update, 'Created a pre-update recovery snapshot immediately before patching.');
            $this->copyReleaseIntoInstall($packageRoot, $installRoot, $update);
            $this->flushOpcache();
            $this->appendLog($update, 'Flushed OPcache after file replacement.');
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $this->appendLog($update, trim(\Illuminate\Support\Facades\Artisan::output()) !== '' ? trim(\Illuminate\Support\Facades\Artisan::output()) : 'Database migrations completed.');
            foreach (['optimize:clear', 'storage:link', 'queue:restart'] as $command) {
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
            $this->appendLog($update, 'system:doctor completed.');
            if ($doctorOutput !== '') {
                $this->appendLog($update, $doctorOutput);
            }
            $update->forceFill([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_APPLIED, 'applied_at' => now(), 'summary' => "Updated from {$update->version_from} to {$update->version_to} with backup {$backupFilename} and a pre-update recovery snapshot."])->save();
        } catch (\Throwable $exception) {
            $message = $exception->getMessage();
            $update->forceFill([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'error_message' => $message, 'summary' => $backupFilename ? "Update failed after backup {$backupFilename}. Use the latest recovery snapshot to return to the last known-good state before retrying." : 'Update failed before backup completed.'])->save();
            $this->appendLog($update, "Update failed: {$message}");
            throw $exception;
        } finally {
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
