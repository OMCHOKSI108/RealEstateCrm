<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_sso_callback_rejects_invalid_stateOperation
{
    public function test_sso_callback_rejects_invalid_state(): void
    {
        $this->createTenantWithAdmin();
        \App\Models\Integration::withoutGlobalScopes()->create(['tenant_id' => $this->tenant->id, 'category' => 'sso', 'driver' => 'google-oauth', 'name' => 'Google', 'config' => ['client_id' => 'test', 'client_secret' => 'secret'], 'is_active' => true]);
        $response = $this->withSession(['sso_tenant_id' => $this->tenant->id, 'sso_driver' => 'google-oauth', '_token' => 'expected-state'])->get(route('sso.callback', ['driver' => 'google-oauth', 'state' => 'invalid-state', 'code' => 'abc']));
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'SSO authentication failed: invalid state.');
    }
}
