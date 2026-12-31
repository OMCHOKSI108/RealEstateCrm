<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_cannot_disable_2fa_when_enforcement_is_onOperation
{
    public function test_cannot_disable_2fa_when_enforcement_is_on(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['require_2fa' => true]);
        $response = $this->delete(route('two-factor.disable'), ['password' => 'password']);
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }
}
