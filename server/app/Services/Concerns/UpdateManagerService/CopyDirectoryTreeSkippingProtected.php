<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CopyDirectoryTreeSkippingProtected
{
    private function copyDirectoryTreeSkippingProtected(string $sourceDirectory, string $targetDirectory, string $logicalRoot): void
    {
        \Illuminate\Support\Facades\File::ensureDirectoryExists($targetDirectory);
        foreach (\Illuminate\Support\Facades\File::allDirectories($sourceDirectory) as $directory) {
            $relativeDirectory = ltrim(\Illuminate\Support\Str::after($directory, $sourceDirectory), DIRECTORY_SEPARATOR);
            if ($relativeDirectory === '') {
                continue;
            }
            $logicalPath = trim($logicalRoot . '/' . str_replace('\\', '/', $relativeDirectory), '/');
            if ($this->isProtectedPath($logicalPath)) {
                continue;
            }
            \Illuminate\Support\Facades\File::ensureDirectoryExists($targetDirectory . DIRECTORY_SEPARATOR . $relativeDirectory);
        }
        foreach (\Illuminate\Support\Facades\File::allFiles($sourceDirectory, true) as $file) {
            if (method_exists($file, 'isLink') && $file->isLink()) {
                continue;
            }
            $relativePath = ltrim(\Illuminate\Support\Str::after($file->getPathname(), $sourceDirectory), DIRECTORY_SEPARATOR);
            $logicalPath = trim($logicalRoot . '/' . str_replace('\\', '/', $relativePath), '/');
            if ($this->isProtectedPath($logicalPath)) {
                continue;
            }
            $targetPath = $targetDirectory . DIRECTORY_SEPARATOR . $relativePath;
            \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($targetPath));
            if (!\Illuminate\Support\Facades\File::copy($file->getPathname(), $targetPath)) {
                throw new \RuntimeException("Failed to copy {$logicalPath} while preparing a rollback-safe restore.");
            }
        }
    }
}
