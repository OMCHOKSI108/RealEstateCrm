<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_demo_removal_is_unavailable_for_real_workspacesOperation
{
    public function test_demo_removal_is_unavailable_for_real_workspaces(): void
    {
        $this->actingAsAdmin();
        $this->post('/onboarding/remove-demo', ['confirmation' => 'REMOVE DEMO', 'password' => 'password'])->assertForbidden();
    }
}
