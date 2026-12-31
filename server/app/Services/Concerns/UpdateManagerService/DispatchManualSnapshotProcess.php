<?php

namespace App\Services\Concerns\UpdateManagerService;

trait DispatchManualSnapshotProcess
{
    private function dispatchManualSnapshotProcess(\App\Models\SystemSnapshot $snapshot): void
    {
        $phpBinary = defined('PHP_BINARY') && PHP_BINARY !== '' ? PHP_BINARY : 'php';
        $artisan = base_path('artisan');
        $snapshotId = (int) $snapshot->getKey();
        if (PHP_OS_FAMILY === 'Windows') {
            $arguments = implode(',', [escapeshellarg($artisan), escapeshellarg('snapshots:process'), escapeshellarg((string) $snapshotId), escapeshellarg('--no-interaction')]);
            $command = 'powershell -NoProfile -Command "Start-Process -FilePath ' . "'" . $phpBinary . "'" . ' -ArgumentList ' . $arguments . ' -WindowStyle Hidden | Out-Null; Start-Sleep -Milliseconds 300"';
            pclose(popen($command, 'r'));
            return;
        }
        $command = escapeshellarg($phpBinary) . ' ' . escapeshellarg($artisan) . ' snapshots:process ' . $snapshotId . ' > /dev/null 2>&1 &';
        exec($command);
    }
}
