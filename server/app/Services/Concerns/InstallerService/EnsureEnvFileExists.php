<?php

namespace App\Services\Concerns\InstallerService;

trait EnsureEnvFileExists
{
    public function ensureEnvFileExists(): void
    {
        $envPath = app()->environmentFilePath();
        $examplePath = app()->environmentPath() . '/.env.example';
        if (!\Illuminate\Support\Facades\File::exists($envPath) && \Illuminate\Support\Facades\File::exists($examplePath)) {
            \Illuminate\Support\Facades\File::copy($examplePath, $envPath);
        }
    }
}
