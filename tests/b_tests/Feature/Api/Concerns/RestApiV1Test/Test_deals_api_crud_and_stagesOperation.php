<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_deals_api_crud_and_stagesOperation
{
    public function test_deals_api_crud_and_stages(): void
    {
        $lead = $this->createLead();
        // Create deal
        $createResponse = $this->postJson('/api/v1/deals', ['lead_id' => $lead->id, 'agent_id' => $this->adminUser->id, 'title' => 'API Test Deal', 'contract_price' => 150000, 'assignment_fee' => 12000], $this->headers);
        $createResponse->assertStatus(201)->assertJson(['success' => true]);
        $dealId = $createResponse->json('deal_id');
        $this->assertDatabaseHas('deals', ['id' => $dealId, 'tenant_id' => $this->tenant->id, 'title' => 'API Test Deal']);
        // List deals
        $this->getJson('/api/v1/deals', $this->headers)->assertStatus(200)->assertJsonStructure(['data']);
        // Show deal
        $this->getJson("/api/v1/deals/{$dealId}", $this->headers)->assertStatus(200)->assertJsonFragment(['title' => 'API Test Deal']);
        // Update deal
        $this->putJson("/api/v1/deals/{$dealId}", ['stage' => 'contacting', 'contract_price' => 160000], $this->headers)->assertStatus(200);
        $this->assertDatabaseHas('deals', ['id' => $dealId, 'stage' => 'contacting', 'contract_price' => 160000]);
        // Stages endpoint
        $this->getJson('/api/v1/deals/stages', $this->headers)->assertStatus(200);
    }
}
