<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_admin_can_update_own_name_and_navigate_back_between_stepsOperation
{
    public function test_admin_can_update_own_name_and_navigate_back_between_steps(): void
    {
        $admin = $this->createTenantWithAdmin(['custom_options' => ['workspace_profile_completed' => true]], ['name' => 'Marcus Johnson', 'onboarding_completed' => false]);
        $this->actingAs($admin)->get('/onboarding?step=1')->assertOk()->assertSee('Your name')->assertDontSee('value="Marcus Johnson"', false);
        $this->put('/onboarding/company', ['admin_name' => 'Om Choksi', 'company_name' => 'Insula Realty', 'timezone' => 'Asia/Kolkata', 'currency' => 'INR'])->assertRedirect(route('onboarding.index', ['step' => 2]));
        $this->assertSame('Om Choksi', $admin->fresh()->name);
        $this->get('/onboarding?step=2')->assertOk()->assertSee('Back to company')->assertSee('Edit name')->assertSee('Om Choksi');
        $this->get('/onboarding?step=3')->assertOk()->assertSee('Back to team');
    }
}
