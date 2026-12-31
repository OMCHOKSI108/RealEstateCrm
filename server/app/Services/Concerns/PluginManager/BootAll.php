<?php

namespace App\Services\Concerns\PluginManager;

trait BootAll
{
    public function bootAll(): void
    {
        try {
            $plugins = \App\Models\Plugin::withoutGlobalScopes()->where('is_active', true)->get();
        } catch (\Throwable $e) {
            // Database might not be set up yet (e.g. during install)
            return;
        }
        foreach ($plugins as $plugin) {
            $this->boot($plugin);
        }
    }
}
