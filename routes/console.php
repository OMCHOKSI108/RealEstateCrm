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

    $validator = Validator::make(
        ['username' => $username, 'password' => $password],
        ['username' => 'required|string|email|max:255', 'password' => 'required|string|min:12|max:72'],
    );

    if ($validator->fails() || strlen($password) > 72) {
        $this->error('Set SUPER_ADMIN_USERNAME to an email address and SUPER_ADMIN_PASSWORD to a password of at least 12 characters and at most 72 bytes.');

        return 1;
    }

    $admin = User::withoutGlobalScopes()->with('role')->where('email', $username)->first();

    if (! $admin?->isAdmin() || ! $admin->role->is_system) {
        $this->error('SUPER_ADMIN_USERNAME must match an existing administrator email.');

        return 1;
    }

    $admin->forceFill([
        'password' => Hash::make($password),
        'remember_token' => null,
    ])->save();

    $this->info('Super Admin password updated.');

    return 0;
})->purpose('Apply the environment password to an existing CRM administrator');
