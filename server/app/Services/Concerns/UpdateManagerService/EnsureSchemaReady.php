<?php

namespace App\Services\Concerns\UpdateManagerService;

trait EnsureSchemaReady
{
    private function ensureSchemaReady(): void
    {
        if (!$this->schemaReady()) {
            throw new \RuntimeException('The in-app updater is not available until the latest migrations are applied. Run php artisan migrate --force first.');
        }
    }
}
