<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait Test_non_admin_can_set_shared_view_as_defaultOperation
{
    public function test_non_admin_can_set_shared_view_as_default(): void
    {
        $this->createTenantWithAdmin();
        // Admin creates a shared view
        $sharedView = $this->createSavedView(['name' => 'Admin Shared View', 'is_shared' => true]);
        // Agent (non-admin) sets it as default
        $agent = $this->createUserWithRole('agent');
        $response = $this->actingAs($agent)->postJson("/saved-views/{$sharedView->id}/default");
        $response->assertOk()->assertJson(['success' => true]);
        // Verify per-user default was stored
        $this->assertDatabaseHas('saved_view_defaults', ['user_id' => $agent->id, 'entity_type' => 'leads', 'saved_view_id' => $sharedView->id]);
    }
}
