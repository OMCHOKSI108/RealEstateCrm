<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_demo_removal_preserves_admin_real_users_and_other_tenantsOperation
{
    public function test_demo_removal_preserves_admin_real_users_and_other_tenants(): void
    {
        $this->actingAsAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $lead = $this->createLead();
        $deal = $this->createDeal(['lead_id' => $lead->id]);
        $demoUser = $this->createUserWithRole('agent', ['email' => 'sarah.williams@demo.com']);
        $realUser = $this->createUserWithRole('agent', ['email' => 'real@example.com']);
        $other = \App\Models\Tenant::create(['name' => 'Other', 'slug' => 'other-data', 'email' => 'other@example.com', 'status' => 'active']);
        $otherUser = \App\Models\User::factory()->create(['tenant_id' => $other->id, 'role_id' => $this->adminUser->role_id]);
        $otherLead = \App\Models\Lead::factory()->create(['tenant_id' => $other->id, 'agent_id' => $otherUser->id]);
        $this->post('/onboarding/remove-demo', ['confirmation' => 'REMOVE DEMO', 'password' => 'password'])->assertRedirect(route('onboarding.index'));
        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);
        $this->assertDatabaseMissing('deals', ['id' => $deal->id]);
        $this->assertDatabaseMissing('users', ['id' => $demoUser->id]);
        $this->assertDatabaseHas('users', ['id' => $realUser->id]);
        $this->assertDatabaseHas('users', ['id' => $this->adminUser->id]);
        $this->assertDatabaseHas('leads', ['id' => $otherLead->id]);
        $this->assertFalse($this->tenant->fresh()->hasDemoWorkspaceData());
    }
}
