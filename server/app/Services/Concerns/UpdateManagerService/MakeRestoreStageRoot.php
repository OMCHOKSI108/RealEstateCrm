<?php

namespace App\Services\Concerns\UpdateManagerService;

trait MakeRestoreStageRoot
{
    private function makeRestoreStageRoot(): string
    {
        $restoreRoot = rtrim((string) config('update-manager.staging_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'restore-' . \Illuminate\Support\Str::uuid();
        \Illuminate\Support\Facades\File::makeDirectory($restoreRoot, 0755, true);
        return $restoreRoot;
    }
}
