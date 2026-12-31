<?php

namespace App\Services\Concerns\UpdateManagerService;

trait DeleteDirectoryContentsSkippingProtected
{
    private function deleteDirectoryContentsSkippingProtected(string $targetDirectory, string $logicalRoot): void
    {
        if (!\Illuminate\Support\Facades\File::exists($targetDirectory) && !is_link($targetDirectory)) {
            return;
        }
        $entries = scandir($targetDirectory);
        if ($entries === false) {
            return;
        }
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $entryPath = $targetDirectory . DIRECTORY_SEPARATOR . $entry;
            $logicalPath = trim($logicalRoot . '/' . str_replace('\\', '/', $entry), '/');
            if ($this->isProtectedPath($logicalPath)) {
                continue;
            }
            if (is_dir($entryPath) && !is_link($entryPath)) {
                $this->deleteDirectoryContentsSkippingProtected($entryPath, $logicalPath);
                if ($this->directoryIsEmpty($entryPath)) {
                    @rmdir($entryPath);
                }
                continue;
            }
            $this->deleteFilesystemEntry($entryPath);
        }
    }
}
