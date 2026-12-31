<?php

namespace App\Services\Concerns\UpdateManagerService;

trait SnapshotPaths
{
    private function snapshotPaths(): array
    {
        return array_values(array_unique(array_merge(['.env', 'server/plugins', 'server/storage/app/public'], (array) config('update-manager.root_files', []), (array) config('update-manager.directories', []))));
    }
}
