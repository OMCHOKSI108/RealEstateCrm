<?php

namespace App\Services\Concerns\InstallerService;

trait ShouldGenerateAppKey
{
    public function shouldGenerateAppKey(): bool
    {
        $appKey = config('app.key');
        return empty($appKey) || $appKey === 'base64:' || $appKey === self::PLACEHOLDER_APP_KEY;
    }
}
