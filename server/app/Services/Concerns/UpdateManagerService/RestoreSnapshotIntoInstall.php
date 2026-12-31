<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestoreSnapshotIntoInstall
{
    private function restoreSnapshotIntoInstall(string $snapshotRoot, string $installRoot, \App\Models\SystemUpdate $update): void
    {
        $paths = $this->readSnapshotPaths($update);
        $this->restorePathsIntoInstallSafely($snapshotRoot, $paths, $installRoot, 'the recovery snapshot');
    }
}
