<?php

namespace App\Services\Concerns\UpdateManagerService;

trait AssertSnapshotPathsExist
{
    private function assertSnapshotPathsExist(string $snapshotRoot, array $paths): void
    {
        foreach ($paths as $relativePath) {
            $sourcePath = $snapshotRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if (!\Illuminate\Support\Facades\File::exists($sourcePath)) {
                throw new \RuntimeException("The recovery snapshot is incomplete. Missing path: {$relativePath}.");
            }
        }
    }
}
