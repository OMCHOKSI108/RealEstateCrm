<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait PermissionChecks
{
    private function permissionChecks(): array
    {
        $webIdentity = $this->detectWebServerIdentity();
        $paths = [['name' => 'storage/app', 'path' => storage_path('app')], ['name' => 'storage/framework', 'path' => storage_path('framework')], ['name' => 'storage/logs', 'path' => storage_path('logs')], ['name' => 'bootstrap/cache', 'path' => base_path('bootstrap/cache')], ['name' => 'plugins/', 'path' => base_path('plugins')]];
        return array_map(function (array $item) use ($webIdentity) {
            $metadata = $this->pathMetadata($item['path']);
            $passed = $item['name'] === 'plugins/' ? is_writable($item['path']) || !file_exists($item['path']) && is_writable(base_path()) : is_writable($item['path']);
            return ['name' => $item['name'], 'path' => $item['path'], \App\Support\Constants::ENUM_PASSED => $passed, 'metadata' => $metadata, 'detail' => $passed ? 'Writable by the current web server process.' : $this->folderPermissionDetail($item['path'], $metadata, $webIdentity), 'remediation' => $passed ? '' : $this->folderPermissionRemediation($item['name'], $item['path'], $metadata, $webIdentity)];
        }, $paths);
    }
}
