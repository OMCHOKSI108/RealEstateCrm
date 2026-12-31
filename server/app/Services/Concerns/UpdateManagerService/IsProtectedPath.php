<?php

namespace App\Services\Concerns\UpdateManagerService;

trait IsProtectedPath
{
    private function isProtectedPath(string $logicalPath): bool
    {
        $normalized = trim(str_replace('\\', '/', $logicalPath), '/');
        foreach ((array) config('update-manager.protected_paths', []) as $protectedPath) {
            $protected = trim(str_replace('\\', '/', $protectedPath), '/');
            if ($normalized === $protected || str_starts_with($normalized, $protected . '/')) {
                return true;
            }
        }
        return false;
    }
}
