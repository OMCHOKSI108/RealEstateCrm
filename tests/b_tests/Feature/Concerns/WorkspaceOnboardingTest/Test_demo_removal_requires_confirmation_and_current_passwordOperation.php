<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_demo_removal_requires_confirmation_and_current_passwordOperation
{
    public function test_demo_removal_requires_confirmation_and_current_password(): void
    {
        $this->actingAsAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $lead = $this->createLead();
        $this->post('/onboarding/remove-demo', ['confirmation' => 'YES', 'password' => 'wrong'])->assertSessionHasErrors(['confirmation', 'password']);
        $this->assertDatabaseHas('leads', ['id' => $lead->id]);
    }
}
