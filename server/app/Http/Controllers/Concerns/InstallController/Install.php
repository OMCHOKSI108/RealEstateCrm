<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait Install
{
    /**
     * Step 4: Run migrations, seeders, and create admin.
     */
    public function install(\Illuminate\Http\Request $request)
    {
        if ($this->isInstalled()) {
            return redirect('/login');
        }
        $this->ensureEnvFileExists();
        $username = config('super_admin.username');
        $password = config('super_admin.password');
        $usesEnvAdmin = filled($username) || filled($password);
        $rules = ['app_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'business_mode' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_WHOLESALE_REALESTATE_ca041a7c']];
        if ($usesEnvAdmin) {
            $credentials = \Illuminate\Support\Facades\Validator::make(['username' => $username, 'password' => $password], ['username' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_EMAIL_MAX_255_bf6eb5c6'], 'password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MIN_12_MAX_72_6c7dc530']]);
            if ($credentials->fails() || strlen($password) > 72) {
                return back()->withErrors(['super_admin' => 'Set SUPER_ADMIN_USERNAME to an email address and SUPER_ADMIN_PASSWORD to a password of at least 12 characters and at most 72 bytes.']);
            }
        } else {
            $rules += ['company_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'admin_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'admin_email' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EMAIL_882c4897'], 'admin_password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MIN_8_CONFIRMED_170d1678']];
        }
        $request->validate($rules);
        $companyName = $usesEnvAdmin ? $request->app_name : $request->company_name;
        $adminEmail = $usesEnvAdmin ? $username : $request->admin_email;
        $adminName = $usesEnvAdmin ? 'Super Admin' : $request->admin_name;
        $adminPassword = $usesEnvAdmin ? $password : $request->admin_password;
        try {
            // Auto-detect APP_URL from the current request
            $appUrl = $this->detectAppUrl($request);
            // Update app name and URL in .env
            $envPath = app()->environmentFilePath();
            $envContent = \Illuminate\Support\Facades\File::get($envPath);
            $envContent = preg_replace('/APP_NAME=.*/', 'APP_NAME="' . $request->app_name . '"', $envContent);
            $envContent = preg_replace('/APP_URL=.*/', 'APP_URL=' . $appUrl, $envContent);
            \Illuminate\Support\Facades\File::put($envPath, $envContent);
            // Create plugins directory if it doesn't exist
            $pluginsPath = base_path('plugins');
            if (!\Illuminate\Support\Facades\File::isDirectory($pluginsPath)) {
                \Illuminate\Support\Facades\File::makeDirectory($pluginsPath, 0755, true);
            }
            // Re-read .env and apply database credentials to the running process.
            // Laravel loads config once at boot, so changes made to .env in step 2
            // are not visible here unless we explicitly reload them.
            $envPath = app()->environmentFilePath();
            $envValues = [];
            foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                if (str_starts_with(trim($line), '#')) {
                    continue;
                }
                if (str_contains($line, '=')) {
                    [$key, $value] = explode('=', $line, 2);
                    $envValues[trim($key)] = trim($value, '"\'');
                }
            }
            $connection = $envValues['DB_CONNECTION'] ?? config('database.default', 'pgsql');
            if ($connection === 'pgsql') {
                config(['database.default' => 'pgsql', 'database.connections.pgsql.host' => $envValues['DB_HOST'] ?? '127.0.0.1', 'database.connections.pgsql.port' => $envValues['DB_PORT'] ?? '5432', 'database.connections.pgsql.database' => $envValues['DB_DATABASE'] ?? 'rrrgroupcrm', 'database.connections.pgsql.username' => $envValues['DB_USERNAME'] ?? 'postgres', 'database.connections.pgsql.password' => $envValues['DB_PASSWORD'] ?? '']);
                \Illuminate\Support\Facades\DB::purge('pgsql');
            } else {
                config(['database.default' => 'mysql', 'database.connections.mysql.host' => $envValues['DB_HOST'] ?? '127.0.0.1', 'database.connections.mysql.port' => $envValues['DB_PORT'] ?? '3306', 'database.connections.mysql.database' => $envValues['DB_DATABASE'] ?? 'rrrgroupcrm', 'database.connections.mysql.username' => $envValues['DB_USERNAME'] ?? 'root', 'database.connections.mysql.password' => $envValues['DB_PASSWORD'] ?? '']);
                \Illuminate\Support\Facades\DB::purge('mysql');
            }
            // Generate APP_KEY if not set
            if (empty(config('app.key')) || config('app.key') === 'base64:' || config('app.key') === self::INSTALLER_PLACEHOLDER_APP_KEY) {
                \Illuminate\Support\Facades\Artisan::call('key:generate', ['--force' => true]);
            }
            // Run migrations
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            // Seed essential data (roles) — pass business mode so the correct role set is created
            $businessMode = $request->input('business_mode', \App\Support\Constants::ENUM_WHOLESALE);
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\Seeders\BaseSeeder', '--force' => true]);
            // BaseSeeder always seeds the wholesale roles as a safe default.
            // If real estate mode, also seed the real estate roles.
            if ($businessMode === \App\Support\Constants::ENUM_REALESTATE) {
                $reRoles = [\App\Support\Constants::ENUM_LISTING_AGENT => 'Listing Agent', \App\Support\Constants::ENUM_BUYERS_AGENT => 'Buyers Agent'];
                foreach ($reRoles as $name => $displayName) {
                    \App\Models\Role::firstOrCreate(['name' => $name], ['display_name' => $displayName, 'is_system' => true]);
                }
            }
            // Create the admin's tenant and account inside a transaction
            $tenant = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $companyName, $adminEmail, $adminName, $adminPassword, $usesEnvAdmin) {
                $slug = \Illuminate\Support\Str::slug($companyName) ?: 'tenant';
                $tenant = \App\Models\Tenant::withoutGlobalScopes()->firstOrNew(['slug' => $slug]);
                $tenant->fill(['name' => $companyName, 'branding_name' => $usesEnvAdmin ? null : $companyName, 'business_mode' => $request->input('business_mode', \App\Support\Constants::ENUM_WHOLESALE), \App\Support\Constants::ENUM_EMAIL => $adminEmail, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_ACTIVE]);
                $tenant->save();
                $adminRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_ADMIN)->first();
                $admin = \App\Models\User::withoutGlobalScopes()->firstOrNew([\App\Support\Constants::ENUM_EMAIL => $adminEmail]);
                $admin->fill(['tenant_id' => $tenant->id, 'role_id' => $adminRole->id, 'name' => $adminName, 'password' => \Illuminate\Support\Facades\Hash::make($adminPassword), 'onboarding_completed' => false]);
                $admin->save();
                return $tenant;
            });
            // Seed demo data into the admin's tenant (not a separate demo tenant)
            $demoDataLoaded = false;
            $demoDataWarning = null;
            if ($request->boolean('load_demo_data')) {
                if (!class_exists(\Faker\Factory::class)) {
                    $demoDataWarning = 'Demo data was skipped because the sample-data package is not available in this build.';
                } elseif ($this->tenantHasDemoData($tenant->id)) {
                    $demoDataWarning = 'Partial demo data from an earlier install attempt was detected, so sample data was not seeded again.';
                } else {
                    try {
                        $seeder = new \Database\Seeders\DemoDataSeeder();
                        $seeder->run($tenant->id);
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
                    // This can fail on some hosting setups and bind-mounted containers.
                    \Illuminate\Support\Facades\Artisan::call('storage:link');
                } catch (\Throwable $e) {
                    $storageLinkMissing = true;
                    \Illuminate\Support\Facades\Log::warning('Storage symlink could not be created during installation.', ['error' => $e->getMessage()]);
                }
            }
            // Verify the symlink was created (may still fail on some hosting)
            if (!file_exists(public_path('storage'))) {
                $storageLinkMissing = true;
                \Illuminate\Support\Facades\Log::warning('Storage symlink could not be created. File uploads may not display correctly. You can create it manually: php artisan storage:link');
            }
            // Switch to database-backed drivers now that the tables exist
            $this->setEnvValue('SESSION_DRIVER', 'database');
            $this->setEnvValue('CACHE_STORE', 'database');
            $this->setEnvValue('QUEUE_CONNECTION', 'database');
            // Write installed.lock
            \Illuminate\Support\Facades\File::put(storage_path('installed.lock'), 'Installed on ' . now()->toDateTimeString());
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            return redirect()->route('install.complete')->with(['installation_completed' => true, 'demo_data_loaded' => $demoDataLoaded, 'demo_data_warning' => $demoDataWarning, 'storage_link_missing' => $storageLinkMissing, 'installation_tenant_id' => $tenant->id, 'installation_admin_email' => $adminEmail]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Installation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withErrors(['install' => 'Installation failed. Please check the application log at storage/logs/ for details.']);
        }
    }
}
