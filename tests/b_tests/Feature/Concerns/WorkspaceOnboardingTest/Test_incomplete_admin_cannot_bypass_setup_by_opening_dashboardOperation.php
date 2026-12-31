<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_incomplete_admin_cannot_bypass_setup_by_opening_dashboardOperation
{
    public function test_incomplete_admin_cannot_bypass_setup_by_opening_dashboard(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('onboarding.index'));
        $this->get('/onboarding')->assertOk()->assertSee('Company name')->assertSee('Company logo');
    }
}
