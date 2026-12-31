<?php

namespace App\Services\Concerns\UpdateManagerService;

trait SnapshotEnv
{
    private function snapshotEnv(\App\Models\SystemUpdate $update): ?string
    {
        $envPath = $this->installRoot() . DIRECTORY_SEPARATOR . '.env';
        if (!\Illuminate\Support\Facades\File::exists($envPath)) {
            return null;
        }
        $snapshotPath = rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "update-{$update->id}.env";
        \Illuminate\Support\Facades\File::copy($envPath, $snapshotPath);
        return $snapshotPath;
    }
}
