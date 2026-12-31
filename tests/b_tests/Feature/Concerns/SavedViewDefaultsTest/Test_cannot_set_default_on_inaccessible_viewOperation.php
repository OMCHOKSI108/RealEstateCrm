<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait Test_cannot_set_default_on_inaccessible_viewOperation
{
    public function test_cannot_set_default_on_inaccessible_view(): void
    {
        $this->createTenantWithAdmin();
        // Create a private view owned by admin (not shared)
        $privateView = $this->createSavedView(['name' => 'Admin Private', 'is_shared' => false]);
        // Agent cannot access it
        $agent = $this->createUserWithRole('agent');
        $response = $this->actingAs($agent)->postJson("/saved-views/{$privateView->id}/default");
        $response->assertForbidden();
        $this->assertDatabaseMissing('saved_view_defaults', ['user_id' => $agent->id, 'saved_view_id' => $privateView->id]);
    }
}
