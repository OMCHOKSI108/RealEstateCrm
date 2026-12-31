<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_team_creation_rejects_roles_from_another_tenantOperation
{
    public function test_team_creation_rejects_roles_from_another_tenant(): void
    {
        $this->actingAsAdmin();
        $other = \App\Models\Tenant::create(['name' => 'Other', 'slug' => 'other-role', 'email' => 'other@example.com', 'status' => 'active']);
        $role = \App\Models\Role::create(['name' => 'other_private', 'display_name' => 'Private', 'tenant_id' => $other->id, 'is_system' => false]);
        $this->post('/onboarding/team', ['name' => 'Wrong Role', 'email' => 'wrong@example.com', 'password' => 'strong-password', 'role_id' => $role->id])->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'wrong@example.com']);
    }
}
