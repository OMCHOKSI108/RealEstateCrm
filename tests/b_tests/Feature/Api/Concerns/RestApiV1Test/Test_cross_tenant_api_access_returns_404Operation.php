<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_cross_tenant_api_access_returns_404Operation
{
    public function test_cross_tenant_api_access_returns_404(): void
    {
        $otherTenant = \App\Models\Tenant::create(['name' => 'Isolated Co', 'slug' => 'isolated-co', 'email' => 'isolated@test.com', 'status' => 'active']);
        $otherLead = \App\Models\Lead::factory()->create(['tenant_id' => $otherTenant->id]);
        $otherDeal = \App\Models\Deal::factory()->create(['tenant_id' => $otherTenant->id, 'lead_id' => $otherLead->id]);
        $this->getJson("/api/v1/deals/{$otherDeal->id}", $this->headers)->assertStatus(404);
    }
}
