<?php

namespace App\Services\Concerns\UpdateManagerService;

trait SnapshotStandaloneEnv
{
    private function snapshotStandaloneEnv(\App\Models\SystemSnapshot $snapshot): ?string
    {
        $envPath = $this->installRoot() . DIRECTORY_SEPARATOR . '.env';
        if (!\Illuminate\Support\Facades\File::exists($envPath)) {
            return null;
        }
        $snapshotPath = rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "snapshot-{$snapshot->id}.env";
        \Illuminate\Support\Facades\File::copy($envPath, $snapshotPath);
        return $snapshotPath;
    }
}
