<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_add_checklist_item_to_other_tenant_dealOperation
{
    public function test_cannot_add_checklist_item_to_other_tenant_deal(): void
    {
        $this->tenant->update(['business_mode' => 'realestate']);
        $this->tenantB->update(['business_mode' => 'realestate']);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $this->actingAs($this->adminUser);
        $response = $this->postJson("/pipeline/{$dealB->id}/checklist/add", ['label' => 'Injected Checklist Item']);
        $response->assertStatus(404);
        $this->assertEquals(0, \App\Models\TransactionChecklist::withoutGlobalScopes()->where('deal_id', $dealB->id)->count());
    }
}
