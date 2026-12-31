<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_login_redirects_new_admin_to_setupOperation
{
    public function test_login_redirects_new_admin_to_setup(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('onboarding.index'));
    }
}
