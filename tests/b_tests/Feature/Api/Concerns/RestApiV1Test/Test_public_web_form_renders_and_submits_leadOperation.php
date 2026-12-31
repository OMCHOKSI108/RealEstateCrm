<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_public_web_form_renders_and_submits_leadOperation
{
    public function test_public_web_form_renders_and_submits_lead(): void
    {
        $this->get('/forms/test-rest-api-v1-key')->assertStatus(200);
        $response = $this->post('/forms/test-rest-api-v1-key', ['first_name' => 'Web', 'last_name' => 'Prospect', 'phone' => '555-8888', 'email' => 'webprospect@example.com', 'property_address' => '100 Main St', 'property_city' => 'Tampa', 'property_state' => 'FL', 'property_zip' => '33602', 'utm_source' => 'google']);
        $response->assertStatus(200);
        $this->assertDatabaseHas('leads', ['tenant_id' => $this->tenant->id, 'first_name' => 'Web', 'last_name' => 'Prospect', 'lead_source' => 'ppc']);
        $this->assertDatabaseHas('properties', ['tenant_id' => $this->tenant->id, 'city' => 'Tampa']);
    }
}
