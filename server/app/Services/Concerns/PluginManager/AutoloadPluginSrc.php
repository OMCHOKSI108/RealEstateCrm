<?php

namespace App\Services\Concerns\PluginManager;

trait AutoloadPluginSrc
{
    /**
     * Autoload plugin src files.
     */
    protected function autoloadPluginSrc(string $pluginDir, string $slug): void
    {
        $srcDir = $pluginDir . '/src';
        if (\Illuminate\Support\Facades\File::isDirectory($srcDir)) {
            foreach (\Illuminate\Support\Facades\File::allFiles($srcDir) as $file) {
                if ($file->getExtension() === 'php') {
                    require_once $file->getPathname();
                }
            }
        }
    }
}
