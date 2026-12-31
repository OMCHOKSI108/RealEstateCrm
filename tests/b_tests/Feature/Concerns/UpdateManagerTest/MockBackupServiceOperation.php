<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait MockBackupServiceOperation
{
    private function mockBackupService(): void
    {
        $backups = [];
        $mock = \Mockery::mock(\App\Services\Settings\BackupService::class);
        $mock->shouldReceive('list')->andReturnUsing(function () use (&$backups) {
            return array_map(fn(string $name) => ['name' => $name, 'size' => '1 KB', 'date' => now()->format('Y-m-d H:i')], $backups);
        });
        $mock->shouldReceive('create')->andReturnUsing(function () use (&$backups) {
            $backups = ['backup-test.sql.gz'];
            return true;
        });
        $mock->shouldReceive('path')->andReturnUsing(fn(string $filename) => $filename === 'backup-test.sql.gz' ? storage_path('app/backups/backup-test.sql.gz') : null);
        $this->app->instance(\App\Services\Settings\BackupService::class, $mock);
        \Illuminate\Support\Facades\File::ensureDirectoryExists(storage_path('app/backups'));
        \Illuminate\Support\Facades\File::put(storage_path('app/backups/backup-test.sql.gz'), 'backup');
    }
}
