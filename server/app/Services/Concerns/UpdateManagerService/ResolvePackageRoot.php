<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ResolvePackageRoot
{
    private function resolvePackageRoot(string $stageRoot): string
    {
        if (\Illuminate\Support\Facades\File::exists($stageRoot . DIRECTORY_SEPARATOR . 'VERSION')) {
            return $stageRoot;
        }
        $directories = \Illuminate\Support\Facades\File::directories($stageRoot);
        foreach ($directories as $directory) {
            if (\Illuminate\Support\Facades\File::exists($directory . DIRECTORY_SEPARATOR . 'VERSION')) {
                return $directory;
            }
        }
        throw new \RuntimeException('The release ZIP does not contain a valid RRRGroupCRM package root.');
    }
}
