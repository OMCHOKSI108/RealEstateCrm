<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CreateRecoverySnapshot
{
    private function createRecoverySnapshot(\App\Models\SystemUpdate $update): array
    {
        $snapshotRoot = rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR);
        \Illuminate\Support\Facades\File::ensureDirectoryExists($snapshotRoot);
        $archivePath = $snapshotRoot . DIRECTORY_SEPARATOR . "update-{$update->id}-snapshot.zip";
        $manifestPath = $snapshotRoot . DIRECTORY_SEPARATOR . "update-{$update->id}-snapshot.json";
        $installRoot = $this->installRoot();
        $paths = $this->snapshotPaths();
        $manifest = ['update_id' => $update->id, 'version_from' => $update->version_from, 'version_to' => $update->version_to, 'captured_at' => now()->toIso8601String(), 'paths' => $paths];
        $zip = new \ZipArchive();
        if ($zip->open($archivePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create the recovery snapshot archive.');
        }
        foreach ($paths as $relativePath) {
            $absolutePath = $installRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if (\Illuminate\Support\Facades\File::isFile($absolutePath)) {
                $zip->addFile($absolutePath, 'rrrgroupcrm/' . $relativePath);
                continue;
            }
            if (\Illuminate\Support\Facades\File::isDirectory($absolutePath)) {
                $this->addDirectoryToZip($zip, $absolutePath, 'rrrgroupcrm/' . $relativePath);
            }
        }
        $zip->addFromString('rrrgroupcrm/snapshot-manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $zip->close();
        \Illuminate\Support\Facades\File::put($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return [$archivePath, $manifestPath];
    }
}
