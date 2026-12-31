<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ResolveFieldValue
{
    /**
     * Resolve a dotted field path against a model.
     * E.g., "property.address" -> $model->property->address
     */
    protected function resolveFieldValue(\Illuminate\Database\Eloquent\Model $model, string $fieldPath)
    {
        $parts = explode('.', $fieldPath);
        $current = $model;
        foreach ($parts as $part) {
            if ($current === null) {
                return null;
            }
            if ($current instanceof \Illuminate\Database\Eloquent\Model) {
                // Check if it's a direct attribute or an accessor
                $value = $current->{$part} ?? null;
                if ($value instanceof \Illuminate\Database\Eloquent\Model || $value instanceof \Illuminate\Database\Eloquent\Collection) {
                    $current = $value;
                } else {
                    return $value;
                }
            } elseif (is_array($current)) {
                return $current[$part] ?? null;
            } else {
                return null;
            }
        }
        // If we ended on a Model, try to return a meaningful string
        if ($current instanceof \Illuminate\Database\Eloquent\Model) {
            return $current->name ?? $current->title ?? $current->id;
        }
        return $current;
    }
}
