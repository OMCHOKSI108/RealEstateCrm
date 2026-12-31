<?php

namespace App\Services\Concerns\UpdateManagerService;

trait FlushOpcache
{
    private function flushOpcache(): void
    {
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
    }
}
