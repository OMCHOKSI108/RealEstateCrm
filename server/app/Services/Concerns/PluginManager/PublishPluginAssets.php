<?php

namespace App\Services\Concerns\PluginManager;

trait PublishPluginAssets
{
    private function publishPluginAssets(string $slug, string $pluginDir): void
    {
        $assetsPath = $pluginDir . '/assets';
        if (!\Illuminate\Support\Facades\File::isDirectory($assetsPath)) {
            return;
        }
        $publicPath = public_path("plugins/{$slug}");
        if (!\Illuminate\Support\Facades\File::isDirectory($publicPath)) {
            \Illuminate\Support\Facades\File::makeDirectory($publicPath, 0755, true);
        }
        \Illuminate\Support\Facades\File::copyDirectory($assetsPath, $publicPath);
    }
}
