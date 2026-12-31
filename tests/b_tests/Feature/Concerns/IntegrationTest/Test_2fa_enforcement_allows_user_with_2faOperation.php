<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_2fa_enforcement_allows_user_with_2faOperation
{
    public function test_2fa_enforcement_allows_user_with_2fa(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['require_2fa' => true]);
        $this->adminUser->update(['two_factor_enabled' => true]);
        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
    }
}
