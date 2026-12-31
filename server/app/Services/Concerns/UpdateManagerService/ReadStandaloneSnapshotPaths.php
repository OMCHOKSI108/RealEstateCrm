<?php

namespace App\Services\Concerns\UpdateManagerService;

trait ReadStandaloneSnapshotPaths
{
    private function readStandaloneSnapshotPaths(\App\Models\SystemSnapshot $snapshot): array
    {
        $manifestPath = $snapshot->snapshot_manifest_path;
        if (!$manifestPath || !\Illuminate\Support\Facades\File::exists($manifestPath)) {
            return $this->snapshotPaths();
        }
        $manifest = json_decode((string) \Illuminate\Support\Facades\File::get($manifestPath), true);
        $paths = \Illuminate\Support\Arr::wrap($manifest['paths'] ?? []);
        return array_values(array_filter($paths, fn($path) => is_string($path) && $path !== ''));
    }
}
