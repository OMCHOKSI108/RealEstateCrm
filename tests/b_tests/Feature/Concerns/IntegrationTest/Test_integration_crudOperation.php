<?php

namespace Tests\Feature\Concerns\IntegrationTest;

trait Test_integration_crudOperation
{
    public function test_integration_crud(): void
    {
        $this->actingAsAdmin();
        // Store (will fail since 'test-driver' is not registered)
        $response = $this->post(route('integrations.store'), ['category' => '2fa', 'driver' => 'nonexistent']);
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }
}
