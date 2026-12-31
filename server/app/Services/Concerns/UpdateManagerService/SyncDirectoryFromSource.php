<?php

namespace App\Services\Concerns\UpdateManagerService;

trait SyncDirectoryFromSource
{
    private function syncDirectoryFromSource(string $sourceDirectory, string $targetDirectory, string $logicalRoot, string $contextLabel): void
    {
        $this->deleteDirectoryContentsSkippingProtected($targetDirectory, $logicalRoot);
        $this->copyDirectoryTreeSkippingProtected($sourceDirectory, $targetDirectory, $logicalRoot);
    }
}
