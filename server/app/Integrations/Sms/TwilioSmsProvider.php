<?php

namespace App\Integrations\Sms;

use App\Contracts\Integrations\SmsProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class TwilioSmsProvider implements SmsProviderInterface
{
    protected array $config = [];
    public function driver(): string
    {
        return 'twilio';
    }
    public function name(): string
    {
        return 'Twilio';
    }
    public function send(string $to, string $message): bool
    {
        $accountSid = $this->config['account_sid'] ?? '';
        $authToken = $this->config['auth_token'] ?? '';
        $fromNumber = $this->config['from_number'] ?? '';
        if (empty($accountSid) || empty($authToken) || empty($fromNumber)) {
            Log::error('Twilio SMS: Missing configuration (account_sid, auth_token, or from_number).');
            return false;
        }
        try {
            $response = Http::withBasicAuth($accountSid, $authToken)->asForm()->post("https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json", ['To' => $to, 'From' => $fromNumber, 'Body' => $message]);
            if ($response->successful()) {
                Log::info('Twilio SMS sent', ['to' => $to, 'sid' => $response->json('sid')]);
                return true;
            }
            Log::error('Twilio SMS failed', ['to' => $to, \App\Support\Constants::ENUM_STATUS => $response->status(), 'error' => $response->json('message', 'Unknown error'), 'code' => $response->json('code')]);
            return false;
        } catch (\Throwable $e) {
            Log::error('Twilio SMS exception', ['to' => $to, 'error' => $e->getMessage()]);
            return false;
        }
    }
    public function requiresConfig(): bool
    {
        return true;
    }
    public function configFields(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_INTEGRATIONS_SMS_TWILIOSMSPROVIDER_CONFIGFIELDS'];
    }
    public function setConfig(array $config): void
    {
        $this->config = $config;
    }
}
