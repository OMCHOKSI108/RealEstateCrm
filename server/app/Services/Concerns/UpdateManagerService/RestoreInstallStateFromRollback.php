<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestoreInstallStateFromRollback
{
    private function restoreInstallStateFromRollback(array $manifest, string $installRoot, string $rollbackRoot): void
    {
        foreach ($manifest as $relativePath => $type) {
            $targetPath = $installRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            $rollbackPath = $rollbackRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if ($type === 'directory') {
                $this->syncDirectoryFromSource($rollbackPath, $targetPath, $relativePath, 'the pre-restore application state');
            } elseif ($type === 'file') {
                if (\Illuminate\Support\Facades\File::exists($targetPath) || is_link($targetPath)) {
                    $this->deleteFilesystemEntry($targetPath);
                }
                \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($targetPath));
                if (!\Illuminate\Support\Facades\File::copy($rollbackPath, $targetPath)) {
                    throw new \RuntimeException("Failed to restore the original file {$relativePath} after restore failure.");
                }
            } elseif (\Illuminate\Support\Facades\File::exists($targetPath) || is_link($targetPath)) {
                $this->deleteFilesystemEntry($targetPath);
            }
        }
    }
}
