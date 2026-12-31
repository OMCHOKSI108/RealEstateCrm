<?php

namespace App\Services\Concerns\UpdateManagerService;

trait CreateStandaloneSnapshot
{
    private function createStandaloneSnapshot(\App\Models\SystemSnapshot $snapshot): array
    {
        $snapshotRoot = rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR);
        \Illuminate\Support\Facades\File::ensureDirectoryExists($snapshotRoot);
        $archivePath = $snapshotRoot . DIRECTORY_SEPARATOR . "snapshot-{$snapshot->id}.zip";
        $manifestPath = $snapshotRoot . DIRECTORY_SEPARATOR . "snapshot-{$snapshot->id}.json";
        $installRoot = $this->installRoot();
        $paths = $this->snapshotPaths();
        $manifest = ['snapshot_id' => $snapshot->id, \App\Support\Constants::ENUM_LABEL => $snapshot->label, 'version' => $snapshot->version, 'captured_at' => now()->toIso8601String(), 'paths' => $paths];
        $zip = new \ZipArchive();
        if ($zip->open($archivePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create the manual recovery snapshot archive.');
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
