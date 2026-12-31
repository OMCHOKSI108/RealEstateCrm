<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_resolves_utm_source_to_ppcOperation
{
    public function test_create_lead_resolves_utm_source_to_ppc(): void
    {
        $response = $this->postJson('/api/v1/leads', ['first_name' => 'UTM', 'last_name' => 'Lead', 'utm_source' => 'google', 'utm_campaign' => 'spring2026'], $this->headers);
        $response->assertStatus(201);
        $response->assertJson(['source' => 'ppc']);
    }
}
