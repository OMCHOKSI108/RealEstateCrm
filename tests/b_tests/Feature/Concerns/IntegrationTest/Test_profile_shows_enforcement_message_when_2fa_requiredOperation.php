<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_profile_shows_enforcement_message_when_2fa_requiredOperation
{
    public function test_profile_shows_enforcement_message_when_2fa_required(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['require_2fa' => true]);
        $this->adminUser->update(['two_factor_enabled' => true]);
        $response = $this->get(route('profile.edit'));
        $response->assertStatus(200);
        $response->assertSee('Your organization requires 2FA');
    }
}
