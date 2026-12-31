<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_admin_can_reset_2fa_for_userOperation
{
    public function test_admin_can_reset_2fa_for_user(): void
    {
        $this->actingAsAdmin();
        $agent = $this->actingAsRole('agent');
        // Give the agent 2FA
        $agent->update(['two_factor_enabled' => true, 'two_factor_secret' => \Illuminate\Support\Facades\Crypt::encryptString('TESTSECRET'), 'two_factor_recovery_codes' => encrypt(['CODE1', 'CODE2']), 'two_factor_provider' => 'totp']);
        // Switch back to admin
        $this->actingAs($this->adminUser);
        $response = $this->delete(route('settings.reset2fa', $agent));
        $response->assertRedirect();
        $fresh = $agent->fresh();
        $this->assertFalse($fresh->two_factor_enabled);
        $this->assertNull($fresh->two_factor_secret);
        $this->assertNull($fresh->two_factor_recovery_codes);
    }
}
