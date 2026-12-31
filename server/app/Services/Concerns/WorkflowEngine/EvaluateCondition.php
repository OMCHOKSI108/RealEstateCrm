<?php

namespace App\Services\Concerns\WorkflowEngine;

trait EvaluateCondition
{
    /**
     * Evaluate a condition step against the model.
     */
    protected function evaluateCondition(\App\Models\WorkflowStep $step, \Illuminate\Database\Eloquent\Model $model): bool
    {
        $field = $step->condition_field;
        $operator = $step->condition_operator;
        $expected = $step->condition_value;
        // Support dotted field names for relations: e.g., property.condition
        $actual = $this->resolveFieldValue($model, $field);
        switch ($operator) {
            case 'equals':
                return (string) $actual === (string) $expected;
            case 'not_equals':
                return (string) $actual !== (string) $expected;
            case 'contains':
                return \Illuminate\Support\Str::contains((string) $actual, (string) $expected);
            case 'not_contains':
                return !\Illuminate\Support\Str::contains((string) $actual, (string) $expected);
            case 'greater_than':
                return (float) $actual > (float) $expected;
            case 'less_than':
                return (float) $actual < (float) $expected;
            case 'is_empty':
                return empty($actual);
            case 'is_not_empty':
                return !empty($actual);
            default:
                return false;
        }
    }
}
