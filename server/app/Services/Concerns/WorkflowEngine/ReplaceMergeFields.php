<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ReplaceMergeFields
{
    /**
     * Replace merge fields like {{field_name}} in text.
     * Supports nested relations: {{lead.first_name}}, {{property.address}}, etc.
     */
    public function replaceMergeFields(string $text, \Illuminate\Database\Eloquent\Model $model): string
    {
        return preg_replace_callback('/\{\{([a-zA-Z0-9_.]+)\}\}/', function ($matches) use ($model) {
            $fieldPath = $matches[1];
            $value = $this->resolveFieldValue($model, $fieldPath);
            return $value !== null ? (string) $value : '';
        }, $text);
    }
}
