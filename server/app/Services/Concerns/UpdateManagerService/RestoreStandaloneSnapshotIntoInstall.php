<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RestoreStandaloneSnapshotIntoInstall
{
    private function restoreStandaloneSnapshotIntoInstall(string $snapshotRoot, \App\Models\SystemSnapshot $snapshot): void
    {
        $paths = $this->readStandaloneSnapshotPaths($snapshot);
        $this->restorePathsIntoInstallSafely($snapshotRoot, $paths, $this->installRoot(), 'the manual recovery snapshot');
    }
}
