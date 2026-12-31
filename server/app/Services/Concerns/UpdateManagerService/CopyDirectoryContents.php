<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CopyDirectoryContents
{
    private function copyDirectoryContents(string $sourceDirectory, string $targetDirectory, string $logicalRoot, \App\Models\SystemUpdate $update): void
    {
        \Illuminate\Support\Facades\File::ensureDirectoryExists($targetDirectory);
        foreach (\Illuminate\Support\Facades\File::allFiles($sourceDirectory, true) as $file) {
            $relativePath = ltrim(\Illuminate\Support\Str::after($file->getPathname(), $sourceDirectory), DIRECTORY_SEPARATOR);
            $logicalPath = trim($logicalRoot . '/' . str_replace('\\', '/', $relativePath), '/');
            if ($this->isProtectedPath($logicalPath)) {
                continue;
            }
            $targetPath = $targetDirectory . DIRECTORY_SEPARATOR . $relativePath;
            \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($targetPath));
            \Illuminate\Support\Facades\File::copy($file->getPathname(), $targetPath);
        }
        $this->appendLog($update, "Updated {$logicalRoot}/");
    }
}
