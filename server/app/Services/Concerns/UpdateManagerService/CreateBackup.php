<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CreateBackup
{
    private function createBackup(): string
    {
        $before = array_column($this->backupService->list(), 'name');
        if (!$this->backupService->create()) {
            throw new \RuntimeException('Automatic database backup failed. The update was not applied.');
        }
        $after = array_column($this->backupService->list(), 'name');
        $newBackups = array_values(array_diff($after, $before));
        return $newBackups[0] ?? $after[0] ?? 'unknown-backup';
    }
}
