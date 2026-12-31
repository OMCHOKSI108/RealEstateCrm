<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_create_lead_detects_duplicate_by_phoneOperation
{
    public function test_create_lead_detects_duplicate_by_phone(): void
    {
        $this->createLead(['phone' => '555-0400']);
        $response = $this->postJson('/api/v1/leads', ['first_name' => 'Dup', 'last_name' => 'Lead', 'phone' => '555-0400'], $this->headers);
        $response->assertStatus(200);
        $response->assertJson(['duplicate' => true]);
    }
}
