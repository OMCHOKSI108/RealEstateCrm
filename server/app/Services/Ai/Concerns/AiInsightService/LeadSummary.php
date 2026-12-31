<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait LeadSummary
{
    public function leadSummary(\App\Models\Lead $lead): string
    {
        $lead->load([\App\Support\Constants::ENUM_PROPERTY, 'activities', \App\Support\Constants::ENUM_DEALS, 'tasks']);
        $context = $this->buildLeadContext($lead);
        // Recent activities (last 10)
        $recentActivities = $lead->activities->sortByDesc('logged_at')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_10'])->map(function ($activity) {
            $date = $activity->logged_at ? $activity->logged_at->format('M d, Y') : ($activity->created_at ? $activity->created_at->format('M d, Y') : '?');
            return "[{$date}] {$activity->type}: {$activity->subject} {$activity->body}";
        })->implode("\n");
        // Deal status
        $dealInfo = '';
        if ($lead->deals->count() > 0) {
            $activeDeal = $lead->deals->whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST, \App\Support\Constants::ENUM_DEAD])->first();
            if ($activeDeal) {
                $dealInfo = "Active Deal: {$activeDeal->title} (Stage: {$activeDeal->stage}, Contract: " . $this->fmt($activeDeal->contract_price ?? 0) . ")\n";
            }
            $dealInfo .= "Total Deals: {$lead->deals->count()}\n";
        } else {
            $dealInfo = "No deals yet.\n";
        }
        // Pending tasks
        $pendingTasks = $lead->tasks->where('is_completed', false)->map(function ($task) {
            $due = $task->due_date ? $task->due_date->format('M d') : '?';
            $overdue = $task->due_date && $task->due_date->isPast() ? ' [OVERDUE]' : '';
            return "- {$task->title} (due: {$due}){$overdue}";
        })->implode("\n");
        // Motivation scores
        $scores = "System Motivation Score: " . ($lead->motivation_score ?? 'N/A') . "/100\n";
        $scores .= "AI Motivation Score: " . ($lead->ai_motivation_score ?? 'N/A') . "/100\n";
        $system = "You are a " . self::modeLabel() . " analyst. Provide a concise situation briefing for a lead. Format your response EXACTLY as:\n\n**Situation:** (2-3 sentences summarizing the lead's current state)\n\n**Key Signals:**\n- bullet points of important indicators\n\n**Risk Factors:**\n- bullet points of concerns\n\n**Recommended Next Action:** (one specific, actionable recommendation)\n\nOutput ONLY the briefing - no introductions or preamble.";
        $prompt = "{$context}\n{$scores}\nRecent Activities (last 10):\n" . ($recentActivities ?: '(none)') . "\n\nDeal Status:\n{$dealInfo}\nPending Tasks:\n" . ($pendingTasks ?: '(none)') . "\n\nProvide the situation briefing:";
        return $this->provider->chat($system, $prompt, ['temperature' => 0.4, 'max_tokens' => 800]);
    }
}
