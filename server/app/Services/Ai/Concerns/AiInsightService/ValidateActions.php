<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait ValidateActions
{
    private static function validateActions(array $parsed): array
    {
        $actions = [];
        $validTypes = [\App\Support\Constants::ENUM_STAGE_CHANGE, \App\Support\Constants::ENUM_CREATE_TASK, \App\Support\Constants::ENUM_ADD_NOTE];
        $validStages = array_keys(\App\Models\Deal::stages());
        foreach (array_slice($parsed, 0, 5) as $action) {
            if (!is_array($action) || !isset($action[\App\Support\Constants::ENUM_TYPE], $action[\App\Support\Constants::ENUM_LABEL])) {
                continue;
            }
            if (!in_array($action[\App\Support\Constants::ENUM_TYPE], $validTypes, true)) {
                continue;
            }
            $clean = [\App\Support\Constants::ENUM_TYPE => $action[\App\Support\Constants::ENUM_TYPE], \App\Support\Constants::ENUM_LABEL => substr($action[\App\Support\Constants::ENUM_LABEL], 0, 120)];
            if ($action[\App\Support\Constants::ENUM_TYPE] === \App\Support\Constants::ENUM_STAGE_CHANGE) {
                if (!isset($action['stage']) || !in_array($action['stage'], $validStages, true)) {
                    continue;
                }
                $clean['stage'] = $action['stage'];
            } elseif ($action[\App\Support\Constants::ENUM_TYPE] === \App\Support\Constants::ENUM_CREATE_TASK) {
                $clean['title'] = substr($action['title'] ?? $action[\App\Support\Constants::ENUM_LABEL], 0, 255);
                $clean['due_days'] = max(1, min(90, (int) ($action['due_days'] ?? 3)));
                $clean['priority'] = in_array($action['priority'] ?? '', ['low', 'medium', 'high'], true) ? $action['priority'] : 'medium';
            } elseif ($action[\App\Support\Constants::ENUM_TYPE] === \App\Support\Constants::ENUM_ADD_NOTE) {
                $clean[\App\Support\Constants::ENUM_TEXT] = substr($action[\App\Support\Constants::ENUM_TEXT] ?? $action[\App\Support\Constants::ENUM_LABEL], 0, 2000);
            }
            $actions[] = $clean;
        }
        return $actions;
    }
}
