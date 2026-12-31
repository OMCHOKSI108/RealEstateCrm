<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ValidatePackageShape
{
    private function validatePackageShape(string $packageRoot): void
    {
        $required = ['server/artisan', 'server/bootstrap/app.php', 'server/config/app.php', 'VERSION'];
        foreach ($required as $path) {
            if (!\Illuminate\Support\Facades\File::exists($packageRoot . DIRECTORY_SEPARATOR . $path)) {
                throw new \RuntimeException("The uploaded package is missing required file {$path}.");
            }
        }
    }
}
