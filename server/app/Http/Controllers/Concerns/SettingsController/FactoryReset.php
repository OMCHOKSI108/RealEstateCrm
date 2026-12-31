<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait FactoryReset
{
    /**
     * Factory reset: wipe database, clear files, remove lock, redirect to installer.
     */
    public function factoryReset(\Illuminate\Http\Request $request)
    {
        if ($request->input('confirmation') !== 'RESET') {
            return back()->with('error', __('You must type RESET to confirm the factory reset.'));
        }
        if (!$request->filled('password') || !\Illuminate\Support\Facades\Hash::check($request->password, auth()->user()->password)) {
            return back()->with('error', __('Incorrect password. Factory reset denied.'));
        }
        // Allow extra time for large databases
        set_time_limit(300);
        // 1. Clear application caches
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        // 2. Delete uploaded files (preserve .gitignore)
        $publicStorage = storage_path('app/public');
        if (\Illuminate\Support\Facades\File::isDirectory($publicStorage)) {
            foreach (\Illuminate\Support\Facades\File::directories($publicStorage) as $dir) {
                \Illuminate\Support\Facades\File::deleteDirectory($dir);
            }
            foreach (\Illuminate\Support\Facades\File::files($publicStorage) as $file) {
                if ($file->getFilename() !== '.gitignore') {
                    \Illuminate\Support\Facades\File::delete($file->getPathname());
                }
            }
        }
        // 3. Clear session files
        $sessionsPath = storage_path('framework/sessions');
        if (\Illuminate\Support\Facades\File::isDirectory($sessionsPath)) {
            foreach (\Illuminate\Support\Facades\File::files($sessionsPath) as $file) {
                if ($file->getFilename() !== '.gitignore') {
                    \Illuminate\Support\Facades\File::delete($file->getPathname());
                }
            }
        }
        // 4. Drop all tables and re-run migrations
        \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
        // 5. Remove the installed lock file to trigger the installer
        \Illuminate\Support\Facades\File::delete(storage_path('installed.lock'));
        // 6. Logout and redirect to installer
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/install');
    }
}
