<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_show_lead_from_other_tenant_returns_404Operation
{
    public function test_show_lead_from_other_tenant_returns_404(): void
    {
        $otherTenant = \App\Models\Tenant::create(['name' => 'Other', 'slug' => 'other', 'email' => 'other@test.com', 'status' => 'active']);
        $otherUser = $this->createUserWithRole('admin');
        $otherLead = \App\Models\Lead::factory()->create(['tenant_id' => $otherTenant->id, 'agent_id' => $otherUser->id]);
        $response = $this->getJson("/api/v1/leads/{$otherLead->id}", $this->headers);
        $response->assertStatus(404);
    }
}
