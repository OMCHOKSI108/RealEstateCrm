<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait FindPluginJson
{
    /**
     * Recursively find plugin.json in extracted directory.
     */
    private function findPluginJson(string $directory): ?string
    {
        $path = $directory . '/plugin.json';
        if (file_exists($path)) {
            return $path;
        }
        // Check one level deep (common ZIP structure with wrapper directory)
        $dirs = \Illuminate\Support\Facades\File::directories($directory);
        foreach ($dirs as $dir) {
            $path = $dir . '/plugin.json';
            if (file_exists($path)) {
                return $path;
            }
        }
        return null;
    }
}
