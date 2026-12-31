<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_team_creation_supports_own_custom_role_and_returns_to_setupOperation
{
    public function test_team_creation_supports_own_custom_role_and_returns_to_setup(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['notification_preferences' => ['team_member_invited' => false]]);
        $role = \App\Models\Role::create(['name' => 'workspace_assistant', 'display_name' => 'Workspace Assistant', 'tenant_id' => $this->tenant->id, 'is_system' => false]);
        $this->post('/onboarding/team', ['name' => 'New Colleague', 'email' => 'colleague@example.com', 'password' => 'strong-password', 'role_id' => $role->id])->assertRedirect(route('onboarding.index', ['step' => 2]));
        $this->assertDatabaseHas('users', ['email' => 'colleague@example.com', 'tenant_id' => $this->tenant->id, 'role_id' => $role->id]);
    }
}
