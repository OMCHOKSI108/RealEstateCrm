<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait EnvWritableRemediation
{
    private function envWritableRemediation(string $envPath, array $metadata, array $webIdentity): string
    {
        $webGroup = $webIdentity['group'] ?? 'www-data';
        $owner = $metadata['owner'] ?? $webIdentity[\App\Support\Constants::ENUM_USER] ?? 'www-data';
        return "Run: chown {$owner}:{$webGroup} .env && chmod 664 .env. This ownership change usually requires sudo or server-admin access. If you were just added to the sudo group, log out and back in before retrying. If storage or bootstrap/cache also fail, fix those paths separately.";
    }
}
