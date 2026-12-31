<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait Test_user_default_does_not_affect_other_usersOperation
{
    public function test_user_default_does_not_affect_other_users(): void
    {
        $this->createTenantWithAdmin();
        $sharedView = $this->createSavedView(['name' => 'Shared View', 'is_shared' => true]);
        $agentA = $this->createUserWithRole('agent');
        $agentB = $this->createUserWithRole('agent');
        // Agent A sets shared view as default
        $this->actingAs($agentA)->postJson("/saved-views/{$sharedView->id}/default")->assertOk();
        // Agent B's index should NOT show it as default
        $response = $this->actingAs($agentB)->getJson('/saved-views?entity_type=leads');
        $response->assertOk();
        $views = $response->json();
        $target = collect($views)->firstWhere('id', $sharedView->id);
        $this->assertNotNull($target);
        $this->assertFalse($target['is_user_default']);
        // Agent A's index should show it as default
        $response = $this->actingAs($agentA)->getJson('/saved-views?entity_type=leads');
        $views = $response->json();
        $target = collect($views)->firstWhere('id', $sharedView->id);
        $this->assertNotNull($target);
        $this->assertTrue($target['is_user_default']);
    }
}
