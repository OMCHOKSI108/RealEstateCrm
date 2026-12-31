<?php

namespace App\Services\Concerns\PluginManager;

trait IsBundled
{
    public function isBundled(string $slug): bool
    {
        return \Illuminate\Support\Facades\File::isDirectory($this->pluginDirectory($slug));
    }
}
