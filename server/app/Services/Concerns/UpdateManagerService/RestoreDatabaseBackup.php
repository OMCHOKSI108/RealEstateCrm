<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestoreDatabaseBackup
{
    private function restoreDatabaseBackup(string $backupFilename): void
    {
        $exitCode = \Illuminate\Support\Facades\Artisan::call('backup:restore', ['filename' => $backupFilename, '--force' => true]);
        if ($exitCode !== 0) {
            $message = trim(\Illuminate\Support\Facades\Artisan::output());
            throw new \RuntimeException($message !== '' ? $message : 'Database restore failed during recovery snapshot restore.');
        }
    }
}
