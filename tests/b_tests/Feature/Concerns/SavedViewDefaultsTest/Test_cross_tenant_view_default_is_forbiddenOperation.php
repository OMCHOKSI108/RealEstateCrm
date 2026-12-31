<?php

namespace Tests\Feature\Concerns\SavedViewDefaultsTest;

trait Test_cross_tenant_view_default_is_forbiddenOperation
{
    public function test_cross_tenant_view_default_is_forbidden(): void
    {
        $this->createTenantWithAdmin();
        $viewInTenantA = $this->createSavedView(['name' => 'Tenant A View']);
        // Create a second tenant with its own user
        $tenantB = \App\Models\Tenant::create(['name' => 'Other Company', 'slug' => 'other-company', 'email' => 'admin@other.com', 'status' => 'active', 'timezone' => 'America/New_York', 'currency' => 'USD', 'date_format' => 'm/d/Y', 'country' => 'US', 'measurement_system' => 'imperial', 'locale' => 'en', 'distribution_method' => 'round_robin']);
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        $otherUser = \App\Models\User::factory()->create(['tenant_id' => $tenantB->id, 'role_id' => $adminRole->id, 'is_active' => true]);
        // Other tenant's user tries to set our view as default
        $response = $this->actingAs($otherUser)->postJson("/saved-views/{$viewInTenantA->id}/default");
        // Should be 403 or 404 (TenantScope hides the view)
        $this->assertTrue(in_array($response->status(), [403, 404]));
    }
}
