<?php

namespace App\Services\Concerns\UpdateManagerService;

trait AppendLog
{
    private function appendLog(\App\Models\SystemUpdate $update, string $message): void
    {
        $logRoot = rtrim((string) config('update-manager.log_root'), DIRECTORY_SEPARATOR);
        \Illuminate\Support\Facades\File::ensureDirectoryExists($logRoot);
        $logPath = $logRoot . DIRECTORY_SEPARATOR . "update-{$update->id}.log";
        \Illuminate\Support\Facades\File::append($logPath, '[' . now()->toDateTimeString() . "] {$message}\n");
    }
}
