<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
class SyncSuperAdminFromEnv extends Command
{
    protected $signature = 'admin:sync-env';
    protected $description = 'Update the super admin login to match SUPER_ADMIN_USERNAME/SUPER_ADMIN_PASSWORD in .env';
    public function handle(): int
    {
        $username = config('super_admin.username');
        $password = config('super_admin.password');
        if (blank($username) || blank($password)) {
            $this->error('Set SUPER_ADMIN_USERNAME and SUPER_ADMIN_PASSWORD in .env first.');
            return self::FAILURE;
        }
        $validator = Validator::make(['username' => $username, 'password' => $password], ['username' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EMAIL_882c4897'], 'password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MIN_8_MAX_72_11540c56']]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }
        $user = User::where(\App\Support\Constants::ENUM_EMAIL, $username)->first() ?? User::whereHas('role', fn($q) => $q->where('name', \App\Support\Constants::ENUM_ADMIN))->oldest('id')->first();
        if (!$user) {
            $this->error('No admin user found. Run `php artisan app:install` first.');
            return self::FAILURE;
        }
        $configuredName = config('super_admin.name');
        if (filled($configuredName)) {
            $user->name = $configuredName;
        } elseif (in_array($user->name, ['Marcus Johnson', 'Amanda Brooks'], true)) {
            $user->name = 'Super Admin';
        }
        $user->email = $username;
        $user->password = $password;
        $user->save();
        $this->info("Synced admin login: {$user->email}");
        return self::SUCCESS;
    }
}
