<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait LeadBriefing
{
    // ── Auto-Briefings (cached, low-cost) ─────────────────────
    public function leadBriefing(\App\Models\Lead $lead): string
    {
        $lead->load([\App\Support\Constants::ENUM_PROPERTY, 'activities', 'tasks', \App\Support\Constants::ENUM_DEALS, \App\Support\Constants::ENUM_AGENT, 'lists']);
        $lastActivity = $lead->activities->sortByDesc('logged_at')->first();
        $daysSinceContact = $lastActivity && $lastActivity->logged_at ? (int) now()->diffInDays($lastActivity->logged_at) : null;
        $overdueTasks = $lead->tasks->filter(fn($t) => !$t->is_completed && $t->due_date && $t->due_date->isPast())->count();
        $pendingTasks = $lead->tasks->filter(fn($t) => !$t->is_completed)->count();
        $activeDeals = $lead->deals->whereNotIn('stage', [\App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST]);
        $data = "Lead: {$lead->full_name} | Status: {$lead->status} | Temp: " . ($lead->temperature ?? '?') . "\n";
        $data .= "Source: {$lead->lead_source} | Agent: " . ($lead->agent->name ?? 'Unassigned') . "\n";
        $data .= "Motivation: " . ($lead->motivation_score ?? 0) . "/100";
        if ($lead->ai_motivation_score !== null) {
            $data .= " (AI: {$lead->ai_motivation_score})";
        }
        $data .= "\n";
        $data .= "Last contact: " . ($daysSinceContact !== null ? "{$daysSinceContact} days ago ({$lastActivity->type})" : "Never contacted") . "\n";
        $data .= "Tasks: {$pendingTasks} pending, {$overdueTasks} overdue\n";
        $data .= "Deals: {$activeDeals->count()} active" . ($activeDeals->count() ? " — " . $activeDeals->map(fn($d) => $d->title . " ({$d->stage})")->implode(', ') : "") . "\n";
        $data .= "Lists: " . ($lead->lists->count() ? $lead->lists->pluck('name')->implode(', ') : "None") . "\n";
        if ($lead->do_not_contact) {
            $data .= "WARNING: DNC flagged\n";
        }
        if ($lead->property) {
            $p = $lead->property;
            $data .= "Property: {$p->address}" . ($p->city ? ", {$p->city}" : "") . " | Type: " . ($p->property_type ?? '?') . " | Condition: " . ($p->condition ?? '?') . "\n";
            if (!\App\Services\BusinessModeService::isRealEstate()) {
                if ($p->after_repair_value) {
                    $data .= "ARV: " . $this->fmt($p->after_repair_value);
                }
                if ($p->repair_estimate) {
                    $data .= " | Repairs: " . $this->fmt($p->repair_estimate);
                }
                if ($p->after_repair_value || $p->repair_estimate) {
                    $data .= "\n";
                }
            } elseif ($p->list_price) {
                $data .= "List Price: " . $this->fmt($p->list_price) . "\n";
            }
        }
        $system = "You are a " . self::modeLabel() . " CRM assistant. Given the lead data below, write a 2-3 sentence briefing that helps the user decide what to do RIGHT NOW. Mention: contact recency, any overdue tasks, deal status, motivation level, and one specific next-step recommendation. Be direct and concise. No bullet points, no headers — just a short paragraph. Output ONLY the briefing.";
        return $this->provider->chat($system, $data, ['temperature' => 0.3, 'max_tokens' => 1024]);
    }
}
