<?php

namespace App\Services\Concerns\UpdateManagerService;

trait MakeRollbackStageRoot
{
    private function makeRollbackStageRoot(): string
    {
        $rollbackRoot = rtrim((string) config('update-manager.staging_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'rollback-' . \Illuminate\Support\Str::uuid();
        \Illuminate\Support\Facades\File::makeDirectory($rollbackRoot, 0755, true);
        return $rollbackRoot;
    }
}
