<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait SummarizeNotes
{
    public function summarizeNotes(\App\Models\Lead $lead): string
    {
        $lead->load(['activities', \App\Support\Constants::ENUM_PROPERTY]);
        $activities = $lead->activities->sortBy('logged_at')->map(function ($activity) {
            $date = $activity->logged_at ? $activity->logged_at->format('M d, Y') : \App\Support\Constants::ENUM_UNKNOWN;
            return "[{$date}] {$activity->type}: {$activity->subject} - {$activity->body}";
        })->implode("\n");
        if (empty(trim($activities))) {
            return 'No activities to summarize.';
        }
        $system = "You are an assistant for a " . self::modeLabel() . " CRM. Analyze lead activity history and produce a concise summary. Include: key takeaways, seller motivation level (high/medium/low), objections raised, next recommended action. Use bullet points. Be brief. Output ONLY the summary - no introductions or preamble.";
        $prompt = "Lead: {$lead->first_name} {$lead->last_name}\nPhone: {$lead->phone}\n\nActivity history:\n{$activities}\n\nProvide a summary:";
        return $this->provider->chat($system, $prompt);
    }
}
