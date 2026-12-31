<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait Impersonate
{
    /**
     * Impersonate a team member for support/debugging.
     */
    public function impersonate(\Illuminate\Http\Request $request, \App\Models\User $user)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        if ($user->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
        // Require the admin's current password for security
        $request->validate(['password' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        if (!\Illuminate\Support\Facades\Hash::check($request->password, auth()->user()->password)) {
            return redirect()->route('settings.index', ['tab' => 'team'])->with('error', __('Incorrect password. Impersonation denied.'));
        }
        $adminId = auth()->id();
        \App\Models\AuditLog::log('impersonation.started', $user, null, ['admin_id' => $adminId, 'target_user_id' => $user->id]);
        session(['impersonating' => $adminId]);
        \Illuminate\Support\Facades\Auth::login($user);
        session()->regenerate();
        return redirect('/dashboard');
    }
}
