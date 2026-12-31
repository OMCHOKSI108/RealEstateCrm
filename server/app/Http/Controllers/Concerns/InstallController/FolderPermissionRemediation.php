<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait FolderPermissionRemediation
{
    private function folderPermissionRemediation(string $logicalName, string $path, array $metadata, array $webIdentity): string
    {
        if (($webIdentity['group'] ?? null) !== null && ($metadata['owner'] ?? null) !== null) {
            return "Run: chown -R {$metadata['owner']}:{$webIdentity['group']} {$logicalName} && chmod -R 775 {$logicalName}. If chown returns \"Operation not permitted\", run it with sudo or ask the server administrator to reset ownership. If you were just added to the sudo group, log out and back in first.";
        }
        return "Grant the web server user write access to {$path}, then re-check the installer.";
    }
}
