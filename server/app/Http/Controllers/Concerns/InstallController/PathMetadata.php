<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait PathMetadata
{
    private function pathMetadata(string $path): array
    {
        if (!file_exists($path)) {
            return ['exists' => false, 'owner' => null, 'group' => null, 'permissions' => null];
        }
        $owner = @fileowner($path);
        $group = @filegroup($path);
        $permissions = substr(sprintf('%o', @fileperms($path)), -4);
        return ['exists' => true, 'owner' => $this->resolveOwnerName($owner), 'group' => $this->resolveGroupName($group), 'permissions' => $permissions ?: null];
    }
}
