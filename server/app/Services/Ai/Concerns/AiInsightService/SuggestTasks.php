<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait SuggestTasks
{
    public function suggestTasks(\App\Models\Lead $lead): array
    {
        $lead->load([\App\Support\Constants::ENUM_PROPERTY, 'activities', 'tasks', \App\Support\Constants::ENUM_DEALS]);
        $recentActivities = $lead->activities->sortByDesc('logged_at')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_10'])->map(function ($activity) {
            $date = $activity->logged_at ? $activity->logged_at->format('M d') : ($activity->created_at ? $activity->created_at->format('M d') : '?');
            return "[{$date}] {$activity->type}: {$activity->subject} {$activity->body}";
        })->implode("\n");
        $existingTasks = $lead->tasks->map(function ($task) {
            $status = $task->is_completed ? 'DONE' : ($task->is_overdue ? 'OVERDUE' : \App\Support\Constants::ENUM_PENDING);
            return "[{$status}] {$task->title} (due: " . ($task->due_date ? $task->due_date->format('M d') : '?') . ")";
        })->implode("\n");
        $system = "You are a " . self::modeLabel() . " task planner. Analyze the lead's current situation and suggest 3-5 specific, actionable next-step tasks. Each task should move the deal forward. Consider: lead status, temperature, recent activity (or lack thereof), existing tasks, property info, and deal stage.\n\nReturn ONLY a JSON array of objects: [{\"title\": \"task title\", \"days_from_now\": <integer 0-30>, \"priority\": \"high|medium|low\", \"reason\": \"one sentence why\"}]\n\nRules:\n- Tasks should be concrete actions (not vague like \"follow up\"), e.g. \"Call seller to discuss repair concerns\", \"Send comp analysis email\", \"Drive by property for condition check\"\n- Don't suggest tasks that duplicate existing pending tasks\n- Suggest urgent tasks (0-1 days) for hot leads or overdue situations\n- Consider what's MISSING: no property info? suggest gathering it. No recent contact? suggest outreach. Property but no deal? suggest making an offer.";
        $prompt = $this->buildLeadContext($lead) . "\n\nRecent activity:\n" . ($recentActivities ?: '(none)') . "\n\nExisting tasks:\n" . ($existingTasks ?: '(none)') . "\n\nHas property: " . ($lead->property ? 'Yes' : 'No') . "\nHas deal(s): " . ($lead->deals->count() > 0 ? 'Yes' : 'No') . "\nToday's date: " . now()->format('M d, Y') . "\n\nSuggest tasks:";
        $response = $this->provider->chat($system, $prompt, ['temperature' => 0.4]);
        $parsed = $this->extractJsonArray($response);
        if (is_array($parsed) && count($parsed) > 0) {
            return array_map(function ($task) {
                return ['title' => $task['title'] ?? 'Follow up', 'days_from_now' => max(0, min(30, (int) ($task['days_from_now'] ?? 1))), 'priority' => in_array($task['priority'] ?? '', ['high', 'medium', 'low'], true) ? $task['priority'] : 'medium', 'reason' => $task['reason'] ?? ''];
            }, array_slice($parsed, 0, 5));
        }
        return [];
    }
}
