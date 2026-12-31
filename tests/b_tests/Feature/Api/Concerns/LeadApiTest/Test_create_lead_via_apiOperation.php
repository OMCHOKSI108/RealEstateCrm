<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_via_apiOperation
{
    public function test_create_lead_via_api(): void
    {
        $response = $this->postJson('/api/v1/leads', ['first_name' => 'API', 'last_name' => 'Lead', 'phone' => '555-0300', 'email' => 'api@lead.com', 'source' => 'website'], $this->headers);
        $response->assertStatus(201);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('leads', ['first_name' => 'API', 'last_name' => 'Lead', 'tenant_id' => $this->tenant->id]);
    }
}
