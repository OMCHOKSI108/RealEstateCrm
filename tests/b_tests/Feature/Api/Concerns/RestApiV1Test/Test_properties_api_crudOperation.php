<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_properties_api_crudOperation
{
    public function test_properties_api_crud(): void
    {
        $lead = $this->createLead();
        $createResponse = $this->postJson('/api/v1/properties', ['lead_id' => $lead->id, 'address' => '742 Evergreen Terrace', 'city' => 'Austin', 'state' => 'TX', 'zip_code' => '78701', 'bedrooms' => 3, 'bathrooms' => 2, 'after_repair_value' => 280000], $this->headers);
        $createResponse->assertStatus(201)->assertJson(['success' => true]);
        $propertyId = $createResponse->json('property_id');
        $this->getJson('/api/v1/properties', $this->headers)->assertStatus(200)->assertJsonStructure(['data']);
        $this->getJson("/api/v1/properties/{$propertyId}", $this->headers)->assertStatus(200)->assertJsonFragment(['city' => 'Austin']);
        $this->putJson("/api/v1/properties/{$propertyId}", ['after_repair_value' => 295000], $this->headers)->assertStatus(200);
        $this->assertDatabaseHas('properties', ['id' => $propertyId, 'after_repair_value' => 295000]);
    }
}
