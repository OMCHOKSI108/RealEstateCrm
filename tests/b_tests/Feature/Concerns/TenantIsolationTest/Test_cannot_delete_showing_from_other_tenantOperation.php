<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_delete_showing_from_other_tenantOperation
{
    public function test_cannot_delete_showing_from_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        $showingB = \App\Models\Showing::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00']);
        $this->actingAs($this->adminUser);
        $response = $this->delete("/showings/{$showingB->id}");
        $response->assertStatus(404);
        $this->assertNotNull(\App\Models\Showing::withoutGlobalScopes()->find($showingB->id));
    }
}
