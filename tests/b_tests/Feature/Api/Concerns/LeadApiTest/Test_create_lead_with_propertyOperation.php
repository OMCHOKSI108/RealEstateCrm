<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_with_propertyOperation
{
    public function test_create_lead_with_property(): void
    {
        $response = $this->postJson('/api/v1/leads', ['first_name' => 'Property', 'last_name' => 'Lead', 'property_address' => '456 Oak Ave', 'property_city' => 'Miami', 'property_state' => 'FL', 'property_zip' => '33101', 'property_type' => 'single_family'], $this->headers);
        $response->assertStatus(201);
        $this->assertNotNull($response->json('property_id'));
    }
}
