<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_showings_index_excludes_other_tenantOperation
{
    public function test_showings_index_excludes_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyA = $this->createProperty();
        \App\Models\Showing::create(['tenant_id' => $this->tenant->id, 'property_id' => $propertyA->id, 'agent_id' => $this->adminUser->id, 'showing_date' => '2026-04-15', 'showing_time' => '14:00']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        \App\Models\Showing::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'showing_date' => '2026-04-16', 'showing_time' => '10:00']);
        $this->actingAs($this->adminUser);
        $response = $this->get('/showings');
        $response->assertStatus(200);
        $response->assertSee($propertyA->address);
        $response->assertDontSee($propertyB->address);
    }
}
