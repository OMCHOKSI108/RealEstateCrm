<?php

namespace App\Services\Concerns\UpdateManagerService;

trait RunPostRestoreMaintenance
{
    private function runPostRestoreMaintenance(): void
    {
        $this->flushOpcache();
        foreach (['optimize:clear', 'storage:link', 'queue:restart'] as $command) {
            try {
                \Illuminate\Support\Facades\Artisan::call($command);
            } catch (\Throwable) {
            }
        }
        \Illuminate\Support\Facades\Artisan::call('system:doctor', ['--json' => true]);
    }
}
