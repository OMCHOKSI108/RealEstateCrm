<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_buyers_api_crudOperation
{
    public function test_buyers_api_crud(): void
    {
        $createResponse = $this->postJson('/api/v1/buyers', ['first_name' => 'Alice', 'last_name' => 'Investor', 'email' => 'alice@investors.test', 'phone' => '555-0199', 'max_purchase_price' => 300000, 'preferred_states' => ['FL', 'TX']], $this->headers);
        $createResponse->assertStatus(201)->assertJson(['success' => true]);
        $buyerId = $createResponse->json('buyer_id');
        $this->getJson('/api/v1/buyers', $this->headers)->assertStatus(200)->assertJsonStructure(['data']);
        $this->getJson("/api/v1/buyers/{$buyerId}", $this->headers)->assertStatus(200)->assertJsonFragment(['email' => 'alice@investors.test']);
        $this->putJson("/api/v1/buyers/{$buyerId}", ['max_purchase_price' => 350000], $this->headers)->assertStatus(200);
        $this->assertDatabaseHas('buyers', ['id' => $buyerId, 'max_purchase_price' => 350000]);
    }
}
