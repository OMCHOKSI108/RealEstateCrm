<?php

namespace App\Services\Concerns\UpdateManagerService;

trait DirectoryIsEmpty
{
    private function directoryIsEmpty(string $path): bool
    {
        $entries = scandir($path);
        return $entries !== false && count(array_diff($entries, ['.', '..'])) === 0;
    }
}
