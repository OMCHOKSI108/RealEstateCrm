<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_only_own_tenant_leads_listedOperation
{
    public function test_only_own_tenant_leads_listed(): void
    {
        $otherTenant = \App\Models\Tenant::create(['name' => 'Other', 'slug' => 'other', 'email' => 'other@test.com', 'status' => 'active']);
        $otherUser = $this->createUserWithRole('admin');
        $this->createLead(['first_name' => 'Mine']);
        \App\Models\Lead::factory()->create(['tenant_id' => $otherTenant->id, 'agent_id' => $otherUser->id, 'first_name' => 'NotMine']);
        $response = $this->getJson('/api/v1/leads', $this->headers);
        $response->assertStatus(200);
        $data = $response->json('data');
        $names = array_column($data, 'first_name');
        $this->assertContains('Mine', $names);
        $this->assertNotContains('NotMine', $names);
    }
}
