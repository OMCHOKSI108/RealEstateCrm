<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_list_leadsOperation
{
    public function test_list_leads(): void
    {
        \App\Models\Lead::factory()->count(3)->create(['tenant_id' => $this->tenant->id, 'agent_id' => $this->adminUser->id]);
        $response = $this->getJson('/api/v1/leads', $this->headers);
        $response->assertStatus(200);
        $response->assertJsonStructure(['data']);
    }
}
