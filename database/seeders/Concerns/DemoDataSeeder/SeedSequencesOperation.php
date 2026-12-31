<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedSequencesOperation
{
    private function seedSequences($tenantId, $faker, $isRealEstate, $lead)
    {
        // ── Drip Sequence ──
        $sequence = \App\Models\Sequence::create(['tenant_id' => $tenantId, 'name' => 'New Lead Follow-Up', 'is_active' => true, 'created_at' => now()->subMonths(5), 'updated_at' => now()->subMonths(5)]);
        if ($isRealEstate) {
            $steps = [['order' => 1, 'delay_days' => 0, 'action_type' => \App\Support\Constants::ENUM_SMS, 'message_template' => "Hi {first_name}, this is {agent_name} from {company_name}. I'd love to discuss the current market value of your property at {address}. Are you considering selling?"], ['order' => 2, 'delay_days' => 2, 'action_type' => \App\Support\Constants::ENUM_CALL, 'message_template' => 'Follow-up call to discuss listing opportunity for {address}'], ['order' => 3, 'delay_days' => 5, 'action_type' => \App\Support\Constants::ENUM_EMAIL, 'message_template' => "Subject: Free Market Analysis for {address}\n\nHi {first_name},\n\nI'd like to offer you a complimentary Comparable Market Analysis for your property. This will give you an accurate picture of your home's current value. Would you like to schedule a time to meet?\n\nBest,\n{agent_name}"], ['order' => 4, 'delay_days' => 10, 'action_type' => \App\Support\Constants::ENUM_EMAIL, 'message_template' => 'Market update and listing strategy for {address}'], ['order' => 5, 'delay_days' => 15, 'action_type' => \App\Support\Constants::ENUM_CALL, 'message_template' => "Hi {first_name}, just following up on the market analysis for your property. I have some great insights to share. Please call me back at your convenience."]];
        } else {
            $steps = [['order' => 1, 'delay_days' => 0, 'action_type' => \App\Support\Constants::ENUM_SMS, 'message_template' => 'Hi {first_name}, this is {agent_name} from {company_name}. We noticed your property at {address} and would love to discuss options. Are you interested in selling?'], ['order' => 2, 'delay_days' => 2, 'action_type' => \App\Support\Constants::ENUM_CALL, 'message_template' => 'Follow-up call regarding property at {address}'], ['order' => 3, 'delay_days' => 5, 'action_type' => \App\Support\Constants::ENUM_EMAIL, 'message_template' => "Subject: Your Property at {address}\n\nHi {first_name},\n\nWe are cash buyers interested in purchasing your property. We can close in as little as 14 days. Would you like to hear our offer?\n\nBest,\n{agent_name}"], ['order' => 4, 'delay_days' => 10, 'action_type' => \App\Support\Constants::ENUM_DIRECT_MAIL, 'message_template' => 'Send yellow letter to {address}'], ['order' => 5, 'delay_days' => 15, 'action_type' => \App\Support\Constants::ENUM_VOICEMAIL, 'message_template' => 'Hi {first_name}, just checking in one last time about your property. Call us back at any time.']];
        }
        foreach ($steps as $step) {
            \App\Models\SequenceStep::create(array_merge($step, ['sequence_id' => $sequence->id]));
        }
        // Enroll first 3 leads
        $enrollLeads = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenantId)->take(\App\Support\Constants::QUERY_LIMITS['TAKE_3'])->get();
        foreach ($enrollLeads as $lead) {
            \App\Models\SequenceEnrollment::create(['sequence_id' => $sequence->id, 'lead_id' => $lead->id, 'tenant_id' => $tenantId, 'current_step' => 1, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_ACTIVE, 'last_step_at' => $faker->dateTimeBetween(\Carbon\Carbon::parse($lead->created_at), now())]);
        }
        return [$tenantId ?? null, $isRealEstate ?? null, $lead ?? null, $faker ?? null];
    }
}
