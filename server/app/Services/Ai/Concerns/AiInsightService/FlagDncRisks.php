<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait FlagDncRisks
{
    public function flagDncRisks(\App\Models\Lead $lead): array
    {
        $lead->load('activities');
        $dncService = app(\App\Services\DncService::class);
        $onDncList = $dncService->check($lead);
        $timezoneCheck = $dncService->checkTimezoneRestriction($lead);
        $recentActivities = $lead->activities->where('created_at', '>=', now()->subDays(7));
        $contactAttempts7d = $recentActivities->whereIn(\App\Support\Constants::ENUM_TYPE, [\App\Support\Constants::ENUM_SMS, \App\Support\Constants::ENUM_EMAIL, \App\Support\Constants::ENUM_CALL, \App\Support\Constants::ENUM_VOICEMAIL, \App\Support\Constants::ENUM_DIRECT_MAIL])->count();
        $totalContactAttempts = $lead->activities->whereIn(\App\Support\Constants::ENUM_TYPE, [\App\Support\Constants::ENUM_SMS, \App\Support\Constants::ENUM_EMAIL, \App\Support\Constants::ENUM_CALL, \App\Support\Constants::ENUM_VOICEMAIL, \App\Support\Constants::ENUM_DIRECT_MAIL])->count();
        $notes = $lead->notes ?? '';
        $activities = $lead->activities->map(fn($activity) => "[{$activity->type} - {$activity->created_at->format('m/d/Y')}] {$activity->subject} {$activity->body}")->implode("\n");
        $complianceLaw = \App\Helpers\TenantFormatHelper::complianceLawName();
        $complianceData = "COMPLIANCE DATA (factual, from database):\n";
        $complianceData .= "- Lead DNC flag: " . ($lead->do_not_contact ? 'YES - marked do-not-contact' : 'No') . "\n";
        $complianceData .= "- On tenant DNC list (phone/email match): " . ($onDncList ? 'YES' : 'No') . "\n";
        $complianceData .= "- Lead status: {$lead->status}\n";
        $complianceData .= "- Lead temperature: " . ($lead->temperature ?? \App\Support\Constants::ENUM_UNKNOWN) . "\n";
        $complianceData .= "- Timezone set: " . ($lead->timezone ? $lead->timezone : "NOT SET - cannot verify {$complianceLaw} calling hours") . "\n";
        $complianceData .= "- Current contact window: " . ($timezoneCheck['allowed'] ? 'Within hours (' . $timezoneCheck['local_time'] . ')' : 'OUTSIDE hours (' . $timezoneCheck['local_time'] . ')') . "\n";
        $complianceData .= "- Contact attempts in last 7 days: {$contactAttempts7d}\n";
        $complianceData .= "- Total contact attempts: {$totalContactAttempts}\n";
        $complianceData .= "- Phone on file: " . ($lead->phone ? 'Yes' : 'No') . "\n";
        $complianceData .= "- Email on file: " . ($lead->email ? 'Yes' : 'No') . "\n";
        $complianceData .= "- Lead source: " . ($lead->lead_source ?? \App\Support\Constants::ENUM_UNKNOWN) . "\n";
        $system = "You are a {$complianceLaw}/DNC compliance analyst for a real estate company. You will receive factual compliance data from the CRM database AND the lead's notes/activity history. Assess the OVERALL compliance risk of continuing to contact this lead.\n\nRisk factors to evaluate:\n1. DNC list status (flag or phone/email match)\n2. Cease & desist language, attorney mentions, explicit stop requests, threats, or hostile tone in notes/activities\n3. Contact frequency (excessive = more than 3 attempts in 7 days without response)\n4. {$complianceLaw} calling hours compliance (8am-9pm in lead's timezone)\n5. Missing timezone (cannot verify {$complianceLaw} compliance)\n6. Lead status (dead, closed_lost = risky to re-contact)\n7. Missing consent indicators for cold outreach sources (list_import, cold_call)\n8. No phone/email on file (incomplete contact info)\n\nBe practical and err toward caution. Even one significant factor should elevate risk above 'none'.\n\nReturn ONLY a JSON object: {\"risk_level\": \"high|medium|low|none\", \"flags\": [\"specific finding\", ...], \"recommendation\": \"specific action to take\"}";
        $prompt = "Lead: {$lead->first_name} {$lead->last_name}\n\n{$complianceData}\nNotes: " . ($notes ?: '(none)') . "\n\nActivity history:\n" . ($activities ?: '(none)') . "\n\nAssess DNC/compliance risk:";
        $response = $this->provider->chat($system, $prompt, ['temperature' => 0.2]);
        $parsed = $this->extractJsonObject($response, 'risk_level');
        if ($parsed) {
            return ['risk_level' => $parsed['risk_level'], 'flags' => $parsed['flags'] ?? [], 'recommendation' => $parsed['recommendation'] ?? ''];
        }
        return ['risk_level' => 'low', 'flags' => ['Could not parse AI response'], 'recommendation' => $response];
    }
}
