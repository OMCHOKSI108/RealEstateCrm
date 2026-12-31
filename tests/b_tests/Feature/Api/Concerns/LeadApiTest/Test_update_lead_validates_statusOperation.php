<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_update_lead_validates_statusOperation
{
    public function test_update_lead_validates_status(): void
    {
        $lead = $this->createLead();
        $response = $this->putJson("/api/v1/leads/{$lead->id}", ['status' => 'invalid_status'], $this->headers);
        $response->assertStatus(422);
    }
}
