<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait Health
{
    /**
     * Show system health check information.
     */
    public function health()
    {
        $health = ['app_version' => config('app.version', '1.0.0'), 'php_version' => PHP_VERSION, 'laravel_version' => app()->version(), 'db_connection' => 'OK', 'storage_writable' => is_writable(storage_path()), 'queue_driver' => config('queue.default')];
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
        } catch (\Exception $e) {
            $health['db_connection'] = 'FAILED: ' . $e->getMessage();
        }
        // Active plugins with versions
        $health['plugins'] = \App\Models\Plugin::where('tenant_id', auth()->user()->tenant_id)->where('is_active', true)->get(['name', 'version', 'author'])->toArray();
        return response()->json($health);
    }
}
