<?php

namespace App\Services\Concerns\UpdateManagerService;

trait InstallRoot
{
    private function installRoot(): string
    {
        return rtrim((string) config('update-manager.install_root', base_path()), DIRECTORY_SEPARATOR);
    }
}
