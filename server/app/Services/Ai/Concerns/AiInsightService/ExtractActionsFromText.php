<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ExtractActionsFromText
{
    /**
     * Extract actionable items from AI narrative when structured actions weren't provided.
     */
    private static function extractActionsFromText(string $text): array
    {
        $actions = [];
        $validStages = array_keys(\App\Models\Deal::stages());
        $stageNames = \App\Models\Deal::stages();
        $lowerText = strtolower($text);
        // Detect stage change recommendations
        foreach ($stageNames as $slug => $label) {
            $patterns = ['move to ' . strtolower($label), 'move .* to ' . strtolower($label), 'advance to ' . strtolower($label), 'transition to ' . strtolower($label), 'should be in ' . strtolower($label), 'move to ' . str_replace('_', ' ', $slug)];
            foreach ($patterns as $pattern) {
                if (preg_match('/' . $pattern . '/i', $lowerText)) {
                    $actions[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_STAGE_CHANGE, \App\Support\Constants::ENUM_LABEL => 'Move to ' . $label, 'stage' => $slug];
                    break 2;
                }
            }
        }
        // Extract critical/important action items as tasks
        $lines = preg_split('/\n/', $text);
        $taskCount = 0;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($taskCount >= 3) {
                break;
            }
            // Match lines starting with Critical:/Important: or bold critical/important
            if (preg_match('/(?:\*\*)?(?:Critical|Important)(?:\*\*)?[:\s]+(.+)/i', $line, $m)) {
                $taskTitle = trim(preg_replace('/[\*\#]+/', '', $m[1]));
                $taskTitle = preg_replace('/\s+/', ' ', $taskTitle);
                if (strlen($taskTitle) < 10 || strlen($taskTitle) > 200) {
                    continue;
                }
                $priority = stripos($line, 'Critical') !== false ? 'high' : 'medium';
                $dueDays = $priority === 'high' ? 1 : 3;
                // Try to extract timeline from nearby text
                if (preg_match('/within (\d+)\s*(hour|day)/i', $taskTitle, $tm)) {
                    $dueDays = strtolower($tm[2]) === 'hour' ? 1 : (int) $tm[1];
                }
                $actions[] = [\App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_CREATE_TASK, \App\Support\Constants::ENUM_LABEL => substr($taskTitle, 0, 80), 'title' => substr($taskTitle, 0, 255), 'due_days' => max(1, min(14, $dueDays)), 'priority' => $priority];
                $taskCount++;
            }
        }
        return $actions;
    }
}
