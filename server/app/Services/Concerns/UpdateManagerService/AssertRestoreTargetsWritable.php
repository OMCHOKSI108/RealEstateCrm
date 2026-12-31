<?php

namespace App\Services\Concerns\UpdateManagerService;

trait AssertRestoreTargetsWritable
{
    private function assertRestoreTargetsWritable(array $paths, string $installRoot): void
    {
        foreach ($paths as $relativePath) {
            $targetPath = $installRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            $probePath = \Illuminate\Support\Facades\File::exists($targetPath) ? $targetPath : dirname($targetPath);
            while (!\Illuminate\Support\Facades\File::exists($probePath) && dirname($probePath) !== $probePath) {
                $probePath = dirname($probePath);
            }
            if (!is_writable($probePath)) {
                throw new \RuntimeException("Restore cannot continue because {$relativePath} is not writable from the current PHP process.");
            }
        }
    }
}
