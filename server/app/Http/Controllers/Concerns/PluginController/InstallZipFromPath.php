<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait InstallZipFromPath
{
    private function installZipFromPath(string $zipPath, int $tenantId): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return ['success' => false, 'message' => 'Unable to open the downloaded ZIP file.'];
        }
        $tempDir = storage_path('app/tmp/plugin_' . uniqid());
        if (!$this->extractZipSafely($zip, $tempDir)) {
            $zip->close();
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return ['success' => false, 'message' => 'Invalid plugin archive structure.'];
        }
        $zip->close();
        $pluginJsonPath = $this->findPluginJson($tempDir);
        if (!$pluginJsonPath) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return ['success' => false, 'message' => 'Invalid plugin package: plugin.json not found.'];
        }
        $pluginMeta = json_decode(file_get_contents($pluginJsonPath), true);
        if (!$pluginMeta || empty($pluginMeta['name']) || empty($pluginMeta['slug']) || empty($pluginMeta['version'])) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return ['success' => false, 'message' => 'Invalid plugin.json: name, slug, and version are required.'];
        }
        $slug = $pluginMeta['slug'];
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return ['success' => false, 'message' => 'Invalid plugin slug: must contain only lowercase letters, numbers, and hyphens.'];
        }
        $pluginDir = base_path("plugins/{$slug}");
        if (\Illuminate\Support\Facades\File::exists($pluginDir)) {
            \Illuminate\Support\Facades\File::deleteDirectory($pluginDir);
        }
        $sourceDir = dirname($pluginJsonPath);
        \Illuminate\Support\Facades\File::moveDirectory($sourceDir, $pluginDir);
        \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
        $installedPlugin = app(\App\Services\PluginManager::class)->installBundledPlugin($slug, $tenantId);
        return ['success' => true, 'plugin' => $installedPlugin];
    }
}
