<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_2fa_enforcement_allows_setup_routesOperation
{
    public function test_2fa_enforcement_allows_setup_routes(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['require_2fa' => true]);
        $this->adminUser->update(['two_factor_enabled' => false]);
        $response = $this->get(route('two-factor.setup'));
        $response->assertStatus(200);
    }
}
