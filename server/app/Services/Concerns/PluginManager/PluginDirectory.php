<?php

namespace App\Services\Concerns\PluginManager;

trait PluginDirectory
{
    private function pluginDirectory(string $slug): string
    {
        return base_path("plugins/{$slug}");
    }
}
