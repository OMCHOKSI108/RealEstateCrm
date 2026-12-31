<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateMail
{
    /**
     * Update mail/SMTP settings for the tenant.
     */
    public function updateMail(\Illuminate\Http\Request $request)
    {
        $request->validate(['mail_host' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'mail_port' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_1_MAX_65535_18999ca7'], 'mail_encryption' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN_TLS_SSL_7c01ea4c'], 'mail_username' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'mail_password' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'mail_from_address' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'mail_from_name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf']]);
        $tenant = auth()->user()->tenant;
        $settings = array_filter(['mail_host' => $request->input('mail_host'), 'mail_port' => $request->input('mail_port'), 'mail_encryption' => $request->input('mail_encryption'), 'mail_username' => $request->input('mail_username'), 'mail_password' => $request->filled('mail_password') ? encrypt($request->input('mail_password')) : null, 'mail_from_address' => $request->input('mail_from_address'), 'mail_from_name' => $request->input('mail_from_name')], fn($v) => $v !== null && $v !== '');
        // If password field was left empty, keep the existing encrypted password
        if (!$request->filled('mail_password') && $tenant->mail_settings) {
            $existing = $tenant->mail_settings;
            if (!empty($existing['mail_password'])) {
                $settings['mail_password'] = $existing['mail_password'];
            }
        }
        $tenant->update(['mail_settings' => !empty($settings) ? $settings : null]);
        \App\Models\AuditLog::log('settings.mail_updated', $tenant);
        return redirect()->route('settings.index', ['tab' => \App\Support\Constants::ENUM_EMAIL])->with('success', __('Email settings updated.'));
    }
}
