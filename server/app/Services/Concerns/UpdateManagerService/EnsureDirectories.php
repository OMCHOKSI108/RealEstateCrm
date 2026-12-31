<?php

namespace App\Services\Concerns\UpdateManagerService;

trait EnsureDirectories
{
    private function ensureDirectories(): void
    {
        foreach ([config('update-manager.staging_root'), config('update-manager.log_root'), config('update-manager.snapshot_root')] as $directory) {
            if (!\Illuminate\Support\Facades\File::isDirectory($directory)) {
                \Illuminate\Support\Facades\File::makeDirectory($directory, 0755, true);
            }
        }
    }
}
