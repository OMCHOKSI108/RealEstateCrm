<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait Reset2fa
{
    public function reset2fa(\App\Models\User $user)
    {
        $this->authorize('manageTeamMember', $user);
        if (!$user->two_factor_enabled) {
            return redirect()->route('settings.index', ['tab' => 'team'])->with('error', __('This user does not have 2FA enabled.'));
        }
        $user->update(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_enabled' => false, 'two_factor_provider' => 'totp']);
        \App\Models\AuditLog::log('2fa.reset', $user);
        return redirect()->route('settings.index', ['tab' => 'team'])->with('success', __('2FA has been reset for :name.', ['name' => $user->name]));
    }
}
