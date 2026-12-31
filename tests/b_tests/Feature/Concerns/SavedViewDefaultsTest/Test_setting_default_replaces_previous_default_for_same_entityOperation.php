<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait Test_setting_default_replaces_previous_default_for_same_entityOperation
{
    public function test_setting_default_replaces_previous_default_for_same_entity(): void
    {
        $this->createTenantWithAdmin();
        $viewA = $this->createSavedView(['name' => 'View A']);
        $viewB = $this->createSavedView(['name' => 'View B']);
        // Set View A as default
        $this->actingAs($this->adminUser)->postJson("/saved-views/{$viewA->id}/default")->assertOk();
        $this->assertDatabaseHas('saved_view_defaults', ['user_id' => $this->adminUser->id, 'entity_type' => 'leads', 'saved_view_id' => $viewA->id]);
        // Set View B as default — should replace A
        $this->actingAs($this->adminUser)->postJson("/saved-views/{$viewB->id}/default")->assertOk();
        $this->assertDatabaseHas('saved_view_defaults', ['user_id' => $this->adminUser->id, 'entity_type' => 'leads', 'saved_view_id' => $viewB->id]);
        // Only one default row per user+entity
        $count = \Illuminate\Support\Facades\DB::table('saved_view_defaults')->where('user_id', $this->adminUser->id)->where('entity_type', 'leads')->count();
        $this->assertEquals(1, $count);
    }
}
