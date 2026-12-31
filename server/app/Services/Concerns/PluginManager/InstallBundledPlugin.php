<?php

namespace App\Services\Concerns\PluginManager;

trait InstallBundledPlugin
{
    public function installBundledPlugin(string $slug, int $tenantId): \App\Models\Plugin
    {
        $pluginDir = $this->pluginDirectory($slug);
        $manifest = $this->getManifest($slug);
        if (!\Illuminate\Support\Facades\File::isDirectory($pluginDir) || !$manifest) {
            throw new \RuntimeException('This plugin is not bundled with the current RRRGroupCRM release.');
        }
        if (empty($manifest['name']) || empty($manifest['slug']) || empty($manifest['version'])) {
            throw new \RuntimeException('The bundled plugin manifest is invalid.');
        }
        if (($manifest['slug'] ?? null) !== $slug) {
            throw new \RuntimeException('The bundled plugin manifest slug does not match the requested plugin.');
        }
        $this->runPluginMigrations($slug, $pluginDir);
        $this->publishPluginAssets($slug, $pluginDir);
        return \App\Models\Plugin::withoutGlobalScopes()->updateOrCreate(['tenant_id' => $tenantId, 'slug' => $slug], ['name' => $manifest['name'], 'version' => $manifest['version'], 'author' => $manifest['author'] ?? null, 'description' => $manifest['description'] ?? null, 'is_active' => false, 'installed_at' => now()]);
    }
}
