<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_non_admin_cannot_configure_company_or_remove_dataOperation
{
    public function test_non_admin_cannot_configure_company_or_remove_data(): void
    {
        $this->actingAsRole('agent');
        $this->get('/onboarding')->assertForbidden();
        $this->put('/onboarding/company', ['company_name' => 'Changed'])->assertForbidden();
        $this->post('/onboarding/remove-demo')->assertForbidden();
    }
}
