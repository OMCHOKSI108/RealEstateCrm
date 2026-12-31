<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionUpdateField
{
    /**
     * Action: Update a field on the model.
     */
    protected function actionUpdateField(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $field = $config['field'] ?? null;
        $value = $config['value'] ?? null;
        if (!$field) {
            return 'No field specified';
        }
        // Prevent updating sensitive fields
        $protected = ['id', 'tenant_id', 'password', 'remember_token'];
        if (in_array($field, $protected)) {
            return "Cannot update protected field: {$field}";
        }
        $oldValue = $model->{$field};
        $model->{$field} = $value;
        $model->save();
        return "Updated {$field}: {$oldValue} -> {$value}";
    }
}
