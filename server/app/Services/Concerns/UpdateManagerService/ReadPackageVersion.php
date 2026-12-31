<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ReadPackageVersion
{
    private function readPackageVersion(string $packageRoot): string
    {
        $versionFile = $packageRoot . DIRECTORY_SEPARATOR . 'VERSION';
        if (!\Illuminate\Support\Facades\File::exists($versionFile)) {
            throw new \RuntimeException('The uploaded package is missing its VERSION file.');
        }
        $version = trim((string) \Illuminate\Support\Facades\File::get($versionFile));
        if ($version === '') {
            throw new \RuntimeException('The uploaded package has an empty VERSION file.');
        }
        return $version;
    }
}
