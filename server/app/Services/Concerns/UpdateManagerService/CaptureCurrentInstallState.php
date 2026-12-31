<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CaptureCurrentInstallState
{
    private function captureCurrentInstallState(array $paths, string $installRoot, string $rollbackRoot): array
    {
        $manifest = [];
        foreach ($paths as $relativePath) {
            $targetPath = $installRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            $rollbackPath = $rollbackRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if (\Illuminate\Support\Facades\File::isDirectory($targetPath)) {
                $this->copyDirectoryTreeSkippingProtected($targetPath, $rollbackPath, $relativePath);
                $manifest[$relativePath] = 'directory';
                continue;
            }
            if (\Illuminate\Support\Facades\File::exists($targetPath)) {
                \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($rollbackPath));
                if (!\Illuminate\Support\Facades\File::copy($targetPath, $rollbackPath)) {
                    throw new \RuntimeException("Failed to capture the current file {$relativePath} before restore.");
                }
                $manifest[$relativePath] = 'file';
                continue;
            }
            $manifest[$relativePath] = 'missing';
        }
        return $manifest;
    }
}
