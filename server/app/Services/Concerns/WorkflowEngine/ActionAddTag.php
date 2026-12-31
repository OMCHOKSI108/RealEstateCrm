<?php

namespace App\Services\Concerns\WorkflowEngine;

trait ActionAddTag
{
    /**
     * Action: Add a tag to the model.
     */
    protected function actionAddTag(array $config, \Illuminate\Database\Eloquent\Model $model): string
    {
        $tagName = $config['tag_name'] ?? null;
        if (!$tagName) {
            return 'No tag name specified';
        }
        if (!method_exists($model, 'tags')) {
            return 'Model does not support tags';
        }
        $tenantId = $model->tenant_id ?? null;
        // Find or create the tag
        $tag = \App\Models\Tag::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('name', $tagName)->first();
        if (!$tag) {
            $tag = \App\Models\Tag::create(['tenant_id' => $tenantId, 'name' => $tagName, 'color' => \App\Support\Constants::ENUM_BLUE]);
        }
        // Attach tag if not already attached
        if (!$model->tags()->where('tags.id', $tag->id)->exists()) {
            $model->tags()->attach($tag->id);
        }
        return "Tag added: {$tagName}";
    }
}
