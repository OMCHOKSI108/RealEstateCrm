<?php

namespace App\Services\Concerns\UpdateManagerService;

trait MakeStageRoot
{
    private function makeStageRoot(): string
    {
        $stageRoot = rtrim((string) config('update-manager.staging_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'update-' . \Illuminate\Support\Str::uuid();
        \Illuminate\Support\Facades\File::makeDirectory($stageRoot, 0755, true);
        return $stageRoot;
    }
}
