<?php

namespace App\Services\Concerns\UpdateManagerService;

trait AssertCriticalPathsRestored
{
    private function assertCriticalPathsRestored(string $installRoot): void
    {
        $criticalPaths = ['server/artisan', 'server/public/index.php', 'server/routes/web.php', 'server/vendor/autoload.php'];
        foreach ($criticalPaths as $relativePath) {
            $absolutePath = $installRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if (!\Illuminate\Support\Facades\File::exists($absolutePath)) {
                throw new \RuntimeException("Recovery verification failed. Required path {$relativePath} was not restored.");
            }
        }
    }
}
