<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait Uninstall
{
    /**
     * Remove plugin files and database record.
     */
    public function uninstall(\App\Models\Plugin $plugin)
    {
        abort_unless($plugin->tenant_id === auth()->user()->tenant_id, 403);
        \App\Models\AuditLog::log('plugin.uninstalled', $plugin);
        $pluginDir = base_path("plugins/{$plugin->slug}");
        // Rollback plugin migrations if they exist
        $migrationsPath = $pluginDir . '/migrations';
        if (\Illuminate\Support\Facades\File::isDirectory($migrationsPath)) {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate:rollback', ['--path' => 'plugins/' . $plugin->slug . '/migrations', '--force' => true]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Plugin {$plugin->slug} migration rollback failed: " . $e->getMessage());
            }
        }
        // Remove published assets
        $publicPath = public_path("plugins/{$plugin->slug}");
        if (\Illuminate\Support\Facades\File::exists($publicPath)) {
            \Illuminate\Support\Facades\File::deleteDirectory($publicPath);
        }
        // Remove plugin directory
        if (\Illuminate\Support\Facades\File::exists($pluginDir)) {
            \Illuminate\Support\Facades\File::deleteDirectory($pluginDir);
        }
        $plugin->delete();
        // Clear caches
        try {
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('route:clear');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Cache clear failed during plugin uninstall', ['error' => $e->getMessage()]);
        }
        return redirect()->route('plugins.index')->with('success', 'Plugin uninstalled successfully.');
    }
}
