<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_checklist_scoped_query_excludes_other_tenantOperation
{
    public function test_checklist_scoped_query_excludes_other_tenant(): void
    {
        $dealA = $this->createDeal();
        \App\Models\TransactionChecklist::create(['tenant_id' => $this->tenant->id, 'deal_id' => $dealA->id, 'item_key' => 'inspection', 'label' => 'Home Inspection', 'sort_order' => 1]);
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        \App\Models\TransactionChecklist::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'item_key' => 'appraisal', 'label' => 'Appraisal', 'sort_order' => 1]);
        $this->actingAs($this->adminUser);
        $items = \App\Models\TransactionChecklist::all();
        $this->assertCount(1, $items);
        $this->assertEquals('Home Inspection', $items->first()->label);
    }
}
