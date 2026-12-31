<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_open_house_index_excludes_other_tenantOperation
{
    public function test_open_house_index_excludes_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $propertyA = $this->createProperty();
        \App\Models\OpenHouse::create(['tenant_id' => $this->tenant->id, 'property_id' => $propertyA->id, 'agent_id' => $this->adminUser->id, 'event_date' => '2026-04-20', 'start_time' => '13:00', 'end_time' => '16:00']);
        $propertyB = \App\Models\Property::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id])->id]);
        \App\Models\OpenHouse::create(['tenant_id' => $this->tenantB->id, 'property_id' => $propertyB->id, 'agent_id' => $this->userB->id, 'event_date' => '2026-04-21', 'start_time' => '10:00', 'end_time' => '13:00']);
        $this->actingAs($this->adminUser);
        $response = $this->get('/open-houses');
        $response->assertStatus(200);
        $response->assertSee($propertyA->address);
        $response->assertDontSee($propertyB->address);
    }
}
