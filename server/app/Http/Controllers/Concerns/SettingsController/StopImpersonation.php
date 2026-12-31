<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait StopImpersonation
{
    /**
     * Stop impersonation and return to the admin account.
     */
    public function stopImpersonation()
    {
        $adminId = session('impersonating');
        if ($adminId) {
            $admin = \App\Models\User::withoutGlobalScopes()->where('id', $adminId)->where('tenant_id', auth()->user()->tenant_id)->first();
            if ($admin) {
                \App\Models\AuditLog::log('impersonation.stopped', $admin, null, ['admin_id' => $adminId]);
                \Illuminate\Support\Facades\Auth::login($admin);
                session()->forget('impersonating');
                session()->regenerate();
            }
        }
        return redirect()->route('settings.index');
    }
}
