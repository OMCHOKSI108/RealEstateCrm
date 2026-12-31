<?php

namespace App\Services\Concerns\InstallerService;

trait LoadEnvValues
{
    public function loadEnvValues(): array
    {
        $this->ensureEnvFileExists();
        $values = [];
        $envPath = app()->environmentFilePath();
        if (!\Illuminate\Support\Facades\File::exists($envPath)) {
            return $values;
        }
        foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $values[trim($key)] = trim($value, '"\'');
        }
        return $values;
    }
}
