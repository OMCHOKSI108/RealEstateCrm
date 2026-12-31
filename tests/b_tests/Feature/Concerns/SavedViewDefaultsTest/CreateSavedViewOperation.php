<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait CreateSavedViewOperation
{
    private function createSavedView(array $overrides = []): \App\Models\SavedView
    {
        return \App\Models\SavedView::create(array_merge(['tenant_id' => $this->tenant->id, 'user_id' => $this->adminUser->id, 'entity_type' => 'leads', 'name' => 'Test View', 'filters' => ['status' => 'hot'], 'is_shared' => false], $overrides));
    }
}
