<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_legacy_demo_admin_is_prompted_even_if_old_onboarding_was_skippedOperation
{
    public function test_legacy_demo_admin_is_prompted_even_if_old_onboarding_was_skipped(): void
    {
        $admin = $this->createTenantWithAdmin(['slug' => 'apex-wholesale', 'email' => 'admin@demo.com'], ['onboarding_completed' => true]);
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('onboarding.index'));
        $this->get('/onboarding')->assertSee('Remove demo data');
    }
}
