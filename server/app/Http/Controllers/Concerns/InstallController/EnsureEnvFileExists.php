<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait EnsureEnvFileExists
{
    /**
     * Ensure the installer has a writable environment file to work with.
     */
    private function ensureEnvFileExists(): void
    {
        $envPath = app()->environmentFilePath();
        $examplePath = app()->environmentPath() . '/.env.example';
        if (!\Illuminate\Support\Facades\File::exists($envPath) && \Illuminate\Support\Facades\File::exists($examplePath)) {
            \Illuminate\Support\Facades\File::copy($examplePath, $envPath);
        }
    }
}
