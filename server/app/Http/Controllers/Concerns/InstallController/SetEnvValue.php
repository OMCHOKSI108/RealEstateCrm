<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait SetEnvValue
{
    /**
     * Update a single key in the .env file.
     */
    private function setEnvValue(string $key, string $value): void
    {
        $envPath = app()->environmentFilePath();
        $content = \Illuminate\Support\Facades\File::get($envPath);
        $pattern = '/^#?\s*' . preg_quote($key, '/') . '=.*/m';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $key . '=' . $value, $content);
        } else {
            $content .= "\n{$key}={$value}";
        }
        \Illuminate\Support\Facades\File::put($envPath, $content);
    }
}
