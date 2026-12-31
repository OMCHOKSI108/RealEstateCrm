<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_setup_cannot_finish_or_skip_without_company_profileOperation
{
    public function test_setup_cannot_finish_or_skip_without_company_profile(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->post('/onboarding/complete')->assertSessionHasErrors('company_name');
        $this->post('/onboarding/skip')->assertSessionHasErrors('company_name');
        $this->assertFalse($admin->fresh()->onboarding_completed);
    }
}
