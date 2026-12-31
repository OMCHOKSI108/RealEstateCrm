<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait TestSms
{
    /**
     * Send a test SMS to verify Twilio configuration.
     */
    public function testSms(\Illuminate\Http\Request $request)
    {
        $request->validate(['to' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0']]);
        $tenant = auth()->user()->tenant;
        $manager = app(\App\Integrations\IntegrationManager::class);
        $provider = $manager->getSmsProvider($tenant->id);
        if ($provider->driver() === 'log') {
            return response()->json(['success' => false, 'message' => __('No SMS provider is active. Configure and enable a provider first.')], 422);
        }
        try {
            $result = $provider->send($request->to, __('This is a test message from :app.', ['app' => $tenant->name ?? config('app.name', 'RRRGroupCRM')]));
            if ($result) {
                return response()->json(['success' => true, 'message' => __('Test SMS sent successfully to :number.', [\App\Support\Constants::ENUM_NUMBER => $request->to])]);
            }
            return response()->json(['success' => false, 'message' => __('SMS sending failed. Check your provider credentials and the application log for details.')], 422);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SMS test failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => __('SMS sending failed. Check your provider credentials and the application log for details.')], 422);
        }
    }
}
