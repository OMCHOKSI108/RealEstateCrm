<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_update_lead_via_apiOperation
{
    public function test_update_lead_via_api(): void
    {
        $lead = $this->createLead(['status' => 'new']);
        $response = $this->putJson("/api/v1/leads/{$lead->id}", ['status' => 'contacting', 'temperature' => 'hot'], $this->headers);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertEquals('contacting', $lead->fresh()->status);
        $this->assertEquals('hot', $lead->fresh()->temperature);
    }
}
