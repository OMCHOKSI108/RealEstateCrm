<?php

namespace App\Services\Ai\Concerns\AiDraftingService;

trait DraftFollowUp
{
    public function draftFollowUp(\App\Models\Lead $lead, string $messageType = \App\Support\Constants::ENUM_SMS): string
    {
        $lead->load([\App\Support\Constants::ENUM_PROPERTY, 'activities', \App\Support\Constants::ENUM_AGENT]);
        $context = $this->buildLeadContext($lead);
        $callerContext = $this->buildCallerContext();
        $recentActivities = $lead->activities->sortByDesc('logged_at')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_5'])->map(function ($activity) {
            return "{$activity->type} on " . ($activity->logged_at ? $activity->logged_at->format('M d') : \App\Support\Constants::ENUM_UNKNOWN) . ": {$activity->subject} {$activity->body}";
        })->implode("\n");
        $typeInstructions = match ($messageType) {
            \App\Support\Constants::ENUM_SMS => 'Write an SMS message. Must be under 160 characters. Short, direct, conversational.',
            \App\Support\Constants::ENUM_EMAIL => 'Write an email body (no subject line). Under 200 words. Professional but warm.',
            \App\Support\Constants::ENUM_VOICEMAIL => 'Write a voicemail script to read aloud. 30-45 seconds when spoken. Natural and friendly.',
            \App\Support\Constants::ENUM_CALL => 'Write a concise call script. Include: a brief opener (1-2 sentences), 3-4 key questions to ask, and 2-3 short objection responses. Keep it scannable - this is a reference during a live call, not a novel.',
            \App\Support\Constants::ENUM_DIRECT_MAIL => 'Write a direct mail letter. 150-200 words. Personal, handwritten feel.',
            \App\Support\Constants::ENUM_NOTE => 'Write internal CRM notes summarizing a recommended follow-up strategy for this lead. Brief bullet points.',
            \App\Support\Constants::ENUM_MEETING => 'Write a meeting prep brief: key talking points, seller situation summary, and negotiation strategy. Use bullet points.',
            default => 'Write a follow-up message.',
        };
        $system = "You are a " . self::modeLabel() . " outreach specialist. Your job is to write seller follow-up content. IMPORTANT RULES:\n- Output ONLY the message content. No introductions, no explanations, no \"Here's a...\", no commentary.\n- NEVER use placeholder brackets like [Your Name], [Company], etc. - the caller's real name and company are provided below. Use them.\n- Be empathetic and solution-oriented.\n- Start directly with the message text.";
        $prompt = "{$callerContext}\nLead data:\n{$context}\n\nRecent activity:\n" . ($recentActivities ?: 'No prior contact.') . "\n\nTask: {$typeInstructions}";
        return $this->provider->chat($system, $prompt);
    }
}
