<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_show_lead_via_apiOperation
{
    public function test_show_lead_via_api(): void
    {
        $lead = $this->createLead();
        $response = $this->getJson("/api/v1/leads/{$lead->id}", $this->headers);
        $response->assertStatus(200);
        $response->assertJson(['id' => $lead->id]);
    }
}
