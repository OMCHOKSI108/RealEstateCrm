<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_stats_api_returns_tenant_scoped_kpisOperation
{
    public function test_stats_api_returns_tenant_scoped_kpis(): void
    {
        $lead = $this->createLead();
        \App\Models\Deal::factory()->create(['tenant_id' => $this->tenant->id, 'lead_id' => $lead->id, 'agent_id' => $this->adminUser->id, 'contract_price' => 200000, 'stage' => 'prospecting']);
        // Another tenant's data should not leak into stats
        $otherTenant = \App\Models\Tenant::create(['name' => 'Other Co', 'slug' => 'other-co', 'email' => 'other@test.com', 'status' => 'active']);
        \App\Models\Lead::factory()->create(['tenant_id' => $otherTenant->id]);
        $response = $this->getJson('/api/v1/stats', $this->headers);
        $response->assertStatus(200)->assertJsonStructure(['kpi' => ['leads_this_month', 'leads_last_month', 'lead_change_pct', 'active_deals', 'active_pipeline_value', 'closed_won_this_month', 'revenue_this_month'], 'totals' => ['leads', 'buyers', 'properties'], 'pipeline', 'sources', 'monthly']);
        $this->assertEquals(1, $response->json('totals.leads'));
        $this->assertEquals(1, $response->json('kpi.active_deals'));
    }
}
