<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_setup_can_finish_with_one_admin_and_no_leadsOperation
{
    public function test_setup_can_finish_with_one_admin_and_no_leads(): void
    {
        $admin = $this->createTenantWithAdmin(['custom_options' => ['workspace_profile_completed' => true]], ['onboarding_completed' => false]);
        $this->actingAs($admin)->post('/onboarding/complete')->assertRedirect('/dashboard');
        $this->assertTrue($admin->fresh()->onboarding_completed);
        $this->get('/dashboard')->assertOk()->assertSee('Your workspace starts here');
        $this->assertDatabaseCount('leads', 0);
    }
}
