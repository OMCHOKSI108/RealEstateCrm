<?php

namespace App\Services\Concerns\PluginManager;

trait RunPluginMigrations
{
    private function runPluginMigrations(string $slug, string $pluginDir): void
    {
        $migrationsPath = $pluginDir . '/migrations';
        if (!\Illuminate\Support\Facades\File::isDirectory($migrationsPath)) {
            return;
        }
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--path' => 'plugins/' . $slug . '/migrations', '--force' => true]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Plugin {$slug} migrations failed: " . $e->getMessage());
        }
    }
}
