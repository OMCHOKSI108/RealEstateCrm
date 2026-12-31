<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_activities_api_index_and_storeOperation
{
    public function test_activities_api_index_and_store(): void
    {
        $lead = $this->createLead();
        $createResponse = $this->postJson('/api/v1/activities', ['lead_id' => $lead->id, 'agent_id' => $this->adminUser->id, 'type' => 'call', 'subject' => 'Initial outreach', 'body' => 'Spoke with seller about timeline.'], $this->headers);
        $createResponse->assertStatus(201)->assertJson(['success' => true]);
        $this->getJson('/api/v1/activities?lead_id=' . $lead->id, $this->headers)->assertStatus(200)->assertJsonFragment(['subject' => 'Initial outreach']);
    }
}
