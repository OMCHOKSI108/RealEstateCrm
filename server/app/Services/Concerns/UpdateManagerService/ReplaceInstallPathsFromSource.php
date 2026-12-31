<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ReplaceInstallPathsFromSource
{
    private function replaceInstallPathsFromSource(string $snapshotRoot, array $paths, string $installRoot, string $contextLabel): void
    {
        foreach ($paths as $relativePath) {
            $sourcePath = $snapshotRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            $targetPath = $installRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if (\Illuminate\Support\Facades\File::isDirectory($sourcePath)) {
                $this->syncDirectoryFromSource($sourcePath, $targetPath, $relativePath, $contextLabel);
            } elseif (\Illuminate\Support\Facades\File::exists($sourcePath)) {
                \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($targetPath));
                if (!\Illuminate\Support\Facades\File::copy($sourcePath, $targetPath)) {
                    throw new \RuntimeException("Failed to restore file {$relativePath} from {$contextLabel}.");
                }
            }
        }
    }
}
