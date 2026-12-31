<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestorePathsIntoInstallSafely
{
    private function restorePathsIntoInstallSafely(string $snapshotRoot, array $paths, string $installRoot, string $contextLabel): void
    {
        $this->assertSnapshotPathsExist($snapshotRoot, $paths);
        $this->assertRestoreTargetsWritable($paths, $installRoot);
        $rollbackRoot = $this->makeRollbackStageRoot();
        $rollbackManifest = $this->captureCurrentInstallState($paths, $installRoot, $rollbackRoot);
        try {
            $this->replaceInstallPathsFromSource($snapshotRoot, $paths, $installRoot, $contextLabel);
            $this->assertCriticalPathsRestored($installRoot);
        } catch (\Throwable $exception) {
            try {
                $this->restoreInstallStateFromRollback($rollbackManifest, $installRoot, $rollbackRoot);
                $this->assertCriticalPathsRestored($installRoot);
                throw new \RuntimeException('Restoring from ' . $contextLabel . ' was aborted before completion. The live application files were restored to their pre-restore state. Original error: ' . $exception->getMessage(), 0, $exception);
            } catch (\Throwable $rollbackException) {
                if ($rollbackException instanceof \RuntimeException && str_contains($rollbackException->getMessage(), 'pre-restore state')) {
                    throw $rollbackException;
                }
                throw new \RuntimeException('Restoring from ' . $contextLabel . ' failed and the live files could not be rolled back automatically. Original error: ' . $exception->getMessage() . ' Rollback error: ' . $rollbackException->getMessage(), 0, $exception);
            }
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($rollbackRoot);
        }
    }
}
