<?php

namespace App\Services\Concerns\PluginManager;

trait GetManifest
{
    public function getManifest(string $slug): ?array
    {
        $manifestPath = $this->pluginDirectory($slug) . '/plugin.json';
        if (!\Illuminate\Support\Facades\File::exists($manifestPath)) {
            return null;
        }
        $manifest = json_decode(\Illuminate\Support\Facades\File::get($manifestPath), true);
        return is_array($manifest) ? $manifest : null;
    }
}
