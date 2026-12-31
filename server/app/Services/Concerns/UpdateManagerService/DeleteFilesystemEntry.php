<?php

namespace App\Services\Concerns\UpdateManagerService;

trait DeleteFilesystemEntry
{
    private function deleteFilesystemEntry(string $path): void
    {
        if (is_link($path)) {
            @unlink($path);
            return;
        }
        if (\Illuminate\Support\Facades\File::isDirectory($path)) {
            \Illuminate\Support\Facades\File::deleteDirectory($path);
            return;
        }
        if (\Illuminate\Support\Facades\File::exists($path)) {
            \Illuminate\Support\Facades\File::delete($path);
        }
    }
}
