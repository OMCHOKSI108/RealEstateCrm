<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait FolderPermissionDetail
{
    private function folderPermissionDetail(string $path, array $metadata, array $webIdentity): string
    {
        $owner = $metadata['owner'] ?? \App\Support\Constants::ENUM_UNKNOWN;
        $group = $metadata['group'] ?? \App\Support\Constants::ENUM_UNKNOWN;
        $permissions = $metadata['permissions'] ?? \App\Support\Constants::ENUM_UNKNOWN;
        $webUser = $webIdentity[\App\Support\Constants::ENUM_USER] ?? \App\Support\Constants::ENUM_UNKNOWN;
        $webGroup = $webIdentity['group'] ?? \App\Support\Constants::ENUM_UNKNOWN;
        return "{$path} is not writable by the current web server process ({$webUser}:{$webGroup}). Current owner/group is {$owner}:{$group} with mode {$permissions}.";
    }
}
