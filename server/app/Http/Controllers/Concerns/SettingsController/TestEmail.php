<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait TestEmail
{
    /**
     * Send a test email using current mail settings.
     */
    public function testEmail(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        $tenant = $user->tenant;
        $mail = $tenant->mail_settings ?? [];
        try {
            if (empty($mail['mail_host'])) {
                return response()->json(['success' => false, 'message' => __('No SMTP host configured. Please fill in the SMTP settings and save before testing.')], 422);
            }
            config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => $mail['mail_host'], 'mail.mailers.smtp.port' => $mail['mail_port'] ?? 587, 'mail.mailers.smtp.encryption' => $mail['mail_encryption'] ?? \App\Support\Constants::ENUM_TLS, 'mail.mailers.smtp.username' => $mail['mail_username'] ?? '', 'mail.mailers.smtp.password' => $this->decryptMailPassword($mail['mail_password'] ?? ''), 'mail.mailers.smtp.timeout' => 15, 'mail.from.address' => $mail['mail_from_address'] ?? config('mail.from.address'), 'mail.from.name' => $mail['mail_from_name'] ?? config('mail.from.name')]);
            app('mail.manager')->purge('smtp');
            \Illuminate\Support\Facades\Mail::raw(__('This is a test email from :name. Your SMTP settings are working correctly!', ['name' => $tenant->name]), function ($message) use ($user) {
                $appName = config('app.name', 'RRRGroupCRM');
                $message->to($user->email)->subject(__('Test Email from :app', ['app' => $appName]));
            });
            return response()->json(['success' => true, \App\Support\Constants::ENUM_EMAIL => $user->email]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Test email failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => __('Failed to send test email. Check your SMTP host, port, and credentials.')], 422);
        }
    }
}
