<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_validates_required_fieldsOperation
{
    public function test_create_lead_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/leads', ['phone' => '555-0500'], $this->headers);
        $response->assertStatus(422);
        $response->assertJsonStructure(['error', 'details']);
    }
}
