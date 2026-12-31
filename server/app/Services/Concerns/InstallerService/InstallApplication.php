<?php

namespace App\Services\Concerns\InstallerService;

trait InstallApplication
{
    public function installApplication(array $payload): array
    {
        $this->ensureEnvFileExists();
        $this->syncRuntimeDatabaseConfig();
        if ($this->shouldGenerateAppKey()) {
            \Illuminate\Support\Facades\Artisan::call('key:generate', ['--force' => true]);
        }
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => \Database\Seeders\BaseSeeder::class, '--force' => true]);
        $tenant = \Illuminate\Support\Facades\DB::transaction(function () use ($payload) {
            $slug = \Illuminate\Support\Str::slug($payload['company_name']) ?: 'tenant';
            $tenant = \App\Models\Tenant::withoutGlobalScopes()->firstOrNew(['slug' => $slug]);
            $tenant->fill(['name' => $payload['company_name'], \App\Support\Constants::ENUM_EMAIL => $payload['admin_email'], \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_ACTIVE]);
            $tenant->business_mode = $payload['business_mode'] ?? \App\Support\Constants::ENUM_WHOLESALE;
            $tenant->save();
            $adminRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_ADMIN)->firstOrFail();
            $admin = \App\Models\User::withoutGlobalScopes()->firstOrNew([\App\Support\Constants::ENUM_EMAIL => $payload['admin_email']]);
            $admin->fill(['tenant_id' => $tenant->id, 'role_id' => $adminRole->id, 'name' => $payload['admin_name'], 'password' => \Illuminate\Support\Facades\Hash::make($payload['admin_password']), 'onboarding_completed' => false]);
            $admin->save();
            return $tenant;
        });
        $demoDataLoaded = false;
        $demoDataWarning = null;
        if (!empty($payload['load_demo_data'])) {
            if (!class_exists(\Faker\Factory::class)) {
                $demoDataWarning = 'Demo data was skipped because the sample-data package is not available in this build.';
            } elseif ($this->tenantHasDemoData($tenant->id)) {
                $demoDataWarning = 'Partial demo data from an earlier install attempt was detected, so sample data was not seeded again.';
            } else {
                try {
                    app(\Database\Seeders\DemoDataSeeder::class)->run($tenant->id);
                    $demoDataLoaded = true;
                } catch (\Throwable $e) {
                    $demoDataWarning = 'The base CRM was installed, but demo data could not be loaded. You can continue without it.';
                    \Illuminate\Support\Facades\Log::warning('Demo data seeding failed during installation.', ['error' => $e->getMessage()]);
                }
            }
        }
        $storageLinkMissing = false;
        if (!file_exists(public_path('storage'))) {
            try {
                \Illuminate\Support\Facades\Artisan::call('storage:link');
            } catch (\Throwable $e) {
                $storageLinkMissing = true;
                \Illuminate\Support\Facades\Log::warning('Storage symlink could not be created during installation.', ['error' => $e->getMessage()]);
            }
        }
        if (!file_exists(public_path('storage'))) {
            $storageLinkMissing = true;
            \Illuminate\Support\Facades\Log::warning('Storage symlink could not be created. File uploads may not display correctly. You can create it manually: php artisan storage:link');
        }
        \Illuminate\Support\Facades\File::put(storage_path('installed.lock'), 'Installed on ' . now()->toDateTimeString());
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        return ['tenant' => $tenant, 'demo_data_loaded' => $demoDataLoaded, 'demo_data_warning' => $demoDataWarning, 'storage_link_missing' => $storageLinkMissing];
    }
}
