<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_deals_api_validates_required_lead_idOperation
{
    public function test_deals_api_validates_required_lead_id(): void
    {
        $this->postJson('/api/v1/deals', ['title' => 'Missing Lead Deal'], $this->headers)->assertStatus(422)->assertJsonStructure(['error', 'details']);
    }
}
