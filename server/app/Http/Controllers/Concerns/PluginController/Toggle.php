<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait Toggle
{
    /**
     * Activate or deactivate a plugin.
     */
    public function toggle(\App\Models\Plugin $plugin)
    {
        abort_unless($plugin->tenant_id === auth()->user()->tenant_id, 403);
        $plugin->update(['is_active' => !$plugin->is_active]);
        \App\Models\AuditLog::log('plugin.toggled', $plugin);
        // Clear caches so plugin routes/config take effect
        try {
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('route:clear');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Cache clear failed during plugin toggle', ['error' => $e->getMessage()]);
        }
        $status = $plugin->is_active ? 'activated' : 'deactivated';
        return redirect()->route('plugins.index')->with('success', "Plugin {$status} successfully.");
    }
}
