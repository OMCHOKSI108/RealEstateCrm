<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_demo_removal_replaces_demo_admin_placeholder_nameOperation
{
    public function test_demo_removal_replaces_demo_admin_placeholder_name(): void
    {
        $this->actingAsAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $this->adminUser->update(['name' => 'Marcus Johnson']);
        $this->post('/onboarding/remove-demo', ['confirmation' => 'REMOVE DEMO', 'password' => 'password'])->assertRedirect(route('onboarding.index'));
        $this->assertSame('Super Admin', $this->adminUser->fresh()->name);
    }
}
