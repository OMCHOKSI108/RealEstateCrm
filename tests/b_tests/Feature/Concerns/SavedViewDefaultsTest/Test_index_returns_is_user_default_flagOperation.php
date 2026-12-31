<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait Test_index_returns_is_user_default_flagOperation
{
    public function test_index_returns_is_user_default_flag(): void
    {
        $this->createTenantWithAdmin();
        $viewA = $this->createSavedView(['name' => 'View A']);
        $viewB = $this->createSavedView(['name' => 'View B']);
        // Set View A as default
        $this->actingAs($this->adminUser)->postJson("/saved-views/{$viewA->id}/default");
        $response = $this->actingAs($this->adminUser)->getJson('/saved-views?entity_type=leads');
        $response->assertOk();
        $views = collect($response->json());
        $this->assertTrue($views->firstWhere('id', $viewA->id)['is_user_default']);
        $this->assertFalse($views->firstWhere('id', $viewB->id)['is_user_default']);
    }
}
