<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_update_checklist_item_from_other_tenantOperation
{
    // --- Transaction Checklist cross-tenant isolation ---
    public function test_cannot_update_checklist_item_from_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $itemB = \App\Models\TransactionChecklist::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'item_key' => 'inspection', 'label' => 'Home Inspection', 'status' => 'pending', 'sort_order' => 1]);
        $this->actingAs($this->adminUser);
        $response = $this->patchJson("/checklist/{$itemB->id}", ['status' => 'completed']);
        $response->assertStatus(404);
        $this->assertEquals('pending', $itemB->fresh()->status);
    }
}
