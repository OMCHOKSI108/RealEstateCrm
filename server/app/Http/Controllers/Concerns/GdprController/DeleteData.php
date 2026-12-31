<?php

namespace App\Http\Controllers\Concerns\GdprController;

trait DeleteData
{
    /**
     * Anonymize and deactivate a user account.
     * Admin-only action for GDPR right-to-erasure requests.
     */
    public function deleteData(\Illuminate\Http\Request $request)
    {
        $request->validate(['user_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_EXISTS_USERS_ID_f50d5b85'], 'confirm' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ACCEPTED_5892fa52']]);
        $tenantId = auth()->user()->tenant_id;
        $user = \App\Models\User::withoutGlobalScopes()->where('id', $request->user_id)->where('tenant_id', $tenantId)->first();
        if (!$user) {
            return back()->with('error', __('User not found within your tenant.'));
        }
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', __('You cannot anonymize your own account.'));
        }
        $oldValues = ['name' => $user->name, \App\Support\Constants::ENUM_EMAIL => $user->email];
        // Anonymize personal data
        $anonymizedName = 'Deleted User #' . $user->id;
        $anonymizedEmail = 'deleted-user-' . $user->id . '@anonymized.local';
        $user->update([
            'name' => $anonymizedName,
            \App\Support\Constants::ENUM_EMAIL => $anonymizedEmail,
            'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(64)),
            // Invalidate password with unmatchable hash
            'is_active' => false,
            'remember_token' => null,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_enabled' => false,
        ]);
        \App\Models\AuditLog::log('gdpr.user_data_deleted', $user, $oldValues, ['anonymized_user_id' => $user->id, 'anonymized_name' => $anonymizedName]);
        return back()->with('success', __('User data has been anonymized and account deactivated.'));
    }
}
