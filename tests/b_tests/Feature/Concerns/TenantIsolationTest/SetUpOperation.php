<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait SetUpOperation
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->createTenantWithAdmin();
        $this->tenantB = \App\Models\Tenant::create(['name' => 'Company B', 'slug' => 'company-b', 'email' => 'b@test.com', 'status' => 'active']);
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        $this->userB = \App\Models\User::factory()->create(['tenant_id' => $this->tenantB->id, 'role_id' => $adminRole->id, 'is_active' => true]);
    }
}
