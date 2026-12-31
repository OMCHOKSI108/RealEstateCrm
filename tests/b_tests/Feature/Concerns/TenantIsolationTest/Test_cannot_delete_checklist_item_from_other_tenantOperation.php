<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_delete_checklist_item_from_other_tenantOperation
{
    public function test_cannot_delete_checklist_item_from_other_tenant(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $itemB = \App\Models\TransactionChecklist::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'item_key' => 'title_search', 'label' => 'Title Search & Insurance', 'status' => 'in_progress', 'sort_order' => 5]);
        $this->actingAs($this->adminUser);
        $response = $this->deleteJson("/checklist/{$itemB->id}");
        $response->assertStatus(404);
        $this->assertNotNull(\App\Models\TransactionChecklist::withoutGlobalScopes()->find($itemB->id));
    }
}
