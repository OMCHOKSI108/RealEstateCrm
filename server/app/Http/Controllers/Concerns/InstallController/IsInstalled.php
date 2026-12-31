<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait IsInstalled
{
    /**
     * Check if the application is already installed.
     */
    private function isInstalled(): bool
    {
        $markerPath = storage_path('installed.lock');
        if (\Illuminate\Support\Facades\File::exists($markerPath)) {
            return true;
        }
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('tenants') || !\Illuminate\Support\Facades\Schema::hasTable('users')) {
                return false;
            }
            if (\Illuminate\Support\Facades\DB::table('tenants')->exists() && \Illuminate\Support\Facades\DB::table('users')->exists()) {
                \Illuminate\Support\Facades\File::put($markerPath, 'Recovered install marker on ' . now()->toDateTimeString());
                return true;
            }
        } catch (\Throwable) {
            return false;
        }
        return false;
    }
}
