<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait Complete
{
    /**
     * Step 5: Success screen.
     */
    public function complete()
    {
        abort_unless(session()->has('installation_completed') && session()->has('installation_tenant_id'), 403);
        $tenant = \App\Models\Tenant::withoutGlobalScopes()->find(session('installation_tenant_id'));
        $admin = \App\Models\User::withoutGlobalScopes()->where('tenant_id', session('installation_tenant_id'))->where(\App\Support\Constants::ENUM_EMAIL, session('installation_admin_email'))->first();
        return view('install.complete', ['tenant' => $tenant, \App\Support\Constants::ENUM_ADMIN => $admin]);
    }
}
