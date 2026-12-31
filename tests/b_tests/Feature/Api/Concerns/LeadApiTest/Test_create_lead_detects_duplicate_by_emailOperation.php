<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_detects_duplicate_by_emailOperation
{
    public function test_create_lead_detects_duplicate_by_email(): void
    {
        $this->createLead(['email' => 'existing@lead.com']);
        $response = $this->postJson('/api/v1/leads', ['first_name' => 'Dup', 'last_name' => 'Lead', 'email' => 'existing@lead.com'], $this->headers);
        $response->assertStatus(200);
        $response->assertJson(['duplicate' => true]);
    }
}
