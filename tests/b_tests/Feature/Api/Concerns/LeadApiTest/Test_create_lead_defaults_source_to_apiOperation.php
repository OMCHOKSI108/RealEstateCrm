<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_defaults_source_to_apiOperation
{
    public function test_create_lead_defaults_source_to_api(): void
    {
        $response = $this->postJson('/api/v1/leads', ['first_name' => 'No Source', 'last_name' => 'Lead'], $this->headers);
        $response->assertStatus(201);
        $response->assertJson(['source' => 'api']);
    }
}
