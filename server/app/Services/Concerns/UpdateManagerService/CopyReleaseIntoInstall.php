<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CopyReleaseIntoInstall
{
    private function copyReleaseIntoInstall(string $packageRoot, string $installRoot, \App\Models\SystemUpdate $update): void
    {
        foreach ((array) config('update-manager.root_files', []) as $file) {
            $source = $packageRoot . DIRECTORY_SEPARATOR . $file;
            if (!\Illuminate\Support\Facades\File::exists($source)) {
                continue;
            }
            $target = $installRoot . DIRECTORY_SEPARATOR . $file;
            \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($target));
            \Illuminate\Support\Facades\File::copy($source, $target);
            $this->appendLog($update, "Updated {$file}.");
        }
        foreach ((array) config('update-manager.directories', []) as $directory) {
            $sourceDirectory = $packageRoot . DIRECTORY_SEPARATOR . $directory;
            if (!\Illuminate\Support\Facades\File::isDirectory($sourceDirectory)) {
                continue;
            }
            $targetDirectory = $installRoot . DIRECTORY_SEPARATOR . $directory;
            $this->copyDirectoryContents($sourceDirectory, $targetDirectory, $directory, $update);
        }
    }
}
