<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_2fa_enforcement_redirects_user_without_2faOperation
{
    public function test_2fa_enforcement_redirects_user_without_2fa(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['require_2fa' => true]);
        $this->adminUser->update(['two_factor_enabled' => false]);
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('two-factor.setup'));
    }
}
