<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Artisan::command('crm:apply-super-admin-password', function () {
    $username = config('super_admin.username');
    $password = config('super_admin.password');
    $validator = Validator::make(['username' => $username, 'password' => $password], ['username' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_EMAIL_MAX_255_bf6eb5c6'], 'password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MIN_12_MAX_72_6c7dc530']]);
    if ($validator->fails() || strlen($password) > 72) {
        $this->error('Set SUPER_ADMIN_USERNAME to an email address and SUPER_ADMIN_PASSWORD to a password of at least 12 characters and at most 72 bytes.');
        return 1;
    }
    $admin = User::withoutGlobalScopes()->with('role')->where(\App\Support\Constants::ENUM_EMAIL, $username)->first();
    if (!$admin?->isAdmin() || !$admin->role->is_system) {
        $this->error('SUPER_ADMIN_USERNAME must match an existing administrator email.');
        return 1;
    }
    $admin->forceFill(['password' => Hash::make($password), 'remember_token' => null])->save();
    $this->info('Super Admin password updated.');
    return 0;
})->purpose('Apply the environment password to an existing CRM administrator');
