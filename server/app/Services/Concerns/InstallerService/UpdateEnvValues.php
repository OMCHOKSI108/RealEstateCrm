<?php

namespace App\Services\Concerns\InstallerService;

trait UpdateEnvValues
{
    public function updateEnvValues(array $values): void
    {
        $this->ensureEnvFileExists();
        $envPath = app()->environmentFilePath();
        $envContent = \Illuminate\Support\Facades\File::get($envPath);
        foreach ($values as $key => $value) {
            $pattern = '/^#?\s*' . preg_quote($key, '/') . '=.*/m';
            $line = $key . '=' . $value;
            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $line, $envContent);
            } else {
                $envContent .= PHP_EOL . $line;
            }
        }
        \Illuminate\Support\Facades\File::put($envPath, $envContent);
    }
}
