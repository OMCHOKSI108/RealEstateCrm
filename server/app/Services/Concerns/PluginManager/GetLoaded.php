<?php

namespace App\Services\Concerns\PluginManager;

trait GetLoaded
{
    public function getLoaded(): array
    {
        return $this->loadedPlugins;
    }
}
