<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use App\Models\Buyer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RestApiV1Test extends TestCase
{
    private array $headers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createTenantWithAdmin([
            'api_key' => 'test-rest-api-v1-key',
            'api_enabled' => true,
        ]);
        $this->headers = ['X-API-Key' => 'test-rest-api-v1-key'];
    }

    public function test_deals_api_crud_and_stages(): void
    {
        $lead = $this->createLead();

        // Create deal
        $createResponse = $this->postJson('/api/v1/deals', [
            'lead_id' => $lead->id,
            'agent_id' => $this->adminUser->id,
            'title' => 'API Test Deal',
            'contract_price' => 150000,
            'assignment_fee' => 12000,
        ], $this->headers);

        $createResponse->assertStatus(201)
            ->assertJson(['success' => true]);

        $dealId = $createResponse->json('deal_id');
        $this->assertDatabaseHas('deals', [
            'id' => $dealId,
            'tenant_id' => $this->tenant->id,
            'title' => 'API Test Deal',
        ]);

        // List deals
        $this->getJson('/api/v1/deals', $this->headers)
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        // Show deal
        $this->getJson("/api/v1/deals/{$dealId}", $this->headers)
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'API Test Deal']);

        // Update deal
        $this->putJson("/api/v1/deals/{$dealId}", [
            'stage' => 'contacting',
            'contract_price' => 160000,
        ], $this->headers)->assertStatus(200);

        $this->assertDatabaseHas('deals', [
            'id' => $dealId,
            'stage' => 'contacting',
            'contract_price' => 160000,
        ]);

        // Stages endpoint
        $this->getJson('/api/v1/deals/stages', $this->headers)
            ->assertStatus(200);
    }

    public function test_deals_api_validates_required_lead_id(): void
    {
        $this->postJson('/api/v1/deals', [
            'title' => 'Missing Lead Deal',
        ], $this->headers)->assertStatus(422)
            ->assertJsonStructure(['error', 'details']);
    }

    public function test_buyers_api_crud(): void
    {
        $createResponse = $this->postJson('/api/v1/buyers', [
            'first_name' => 'Alice',
            'last_name' => 'Investor',
            'email' => 'alice@investors.test',
            'phone' => '555-0199',
            'max_purchase_price' => 300000,
            'preferred_states' => ['FL', 'TX'],
        ], $this->headers);

        $createResponse->assertStatus(201)
            ->assertJson(['success' => true]);

        $buyerId = $createResponse->json('buyer_id');

        $this->getJson('/api/v1/buyers', $this->headers)
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->getJson("/api/v1/buyers/{$buyerId}", $this->headers)
            ->assertStatus(200)
            ->assertJsonFragment(['email' => 'alice@investors.test']);

        $this->putJson("/api/v1/buyers/{$buyerId}", [
            'max_purchase_price' => 350000,
        ], $this->headers)->assertStatus(200);

        $this->assertDatabaseHas('buyers', [
            'id' => $buyerId,
            'max_purchase_price' => 350000,
        ]);
    }

    public function test_properties_api_crud(): void
    {
        $lead = $this->createLead();

        $createResponse = $this->postJson('/api/v1/properties', [
            'lead_id' => $lead->id,
            'address' => '742 Evergreen Terrace',
            'city' => 'Austin',
            'state' => 'TX',
            'zip_code' => '78701',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'after_repair_value' => 280000,
        ], $this->headers);

        $createResponse->assertStatus(201)
            ->assertJson(['success' => true]);

        $propertyId = $createResponse->json('property_id');

        $this->getJson('/api/v1/properties', $this->headers)
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $this->getJson("/api/v1/properties/{$propertyId}", $this->headers)
            ->assertStatus(200)
            ->assertJsonFragment(['city' => 'Austin']);

        $this->putJson("/api/v1/properties/{$propertyId}", [
            'after_repair_value' => 295000,
        ], $this->headers)->assertStatus(200);

        $this->assertDatabaseHas('properties', [
            'id' => $propertyId,
            'after_repair_value' => 295000,
        ]);
    }

    public function test_activities_api_index_and_store(): void
    {
        $lead = $this->createLead();

        $createResponse = $this->postJson('/api/v1/activities', [
            'lead_id' => $lead->id,
            'agent_id' => $this->adminUser->id,
            'type' => 'call',
            'subject' => 'Initial outreach',
            'body' => 'Spoke with seller about timeline.',
        ], $this->headers);

        $createResponse->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->getJson('/api/v1/activities?lead_id=' . $lead->id, $this->headers)
            ->assertStatus(200)
            ->assertJsonFragment(['subject' => 'Initial outreach']);
    }

    public function test_stats_api_returns_tenant_scoped_kpis(): void
    {
        $lead = $this->createLead();
        Deal::factory()->create([
            'tenant_id' => $this->tenant->id,
            'lead_id' => $lead->id,
            'agent_id' => $this->adminUser->id,
            'contract_price' => 200000,
            'stage' => 'prospecting',
        ]);

        // Another tenant's data should not leak into stats
        $otherTenant = Tenant::create([
            'name' => 'Other Co',
            'slug' => 'other-co',
            'email' => 'other@test.com',
            'status' => 'active',
        ]);
        Lead::factory()->create(['tenant_id' => $otherTenant->id]);

        $response = $this->getJson('/api/v1/stats', $this->headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'kpi' => [
                    'leads_this_month',
                    'leads_last_month',
                    'lead_change_pct',
                    'active_deals',
                    'active_pipeline_value',
                    'closed_won_this_month',
                    'revenue_this_month',
                ],
                'totals' => ['leads', 'buyers', 'properties'],
                'pipeline',
                'sources',
                'monthly',
            ]);

        $this->assertEquals(1, $response->json('totals.leads'));
        $this->assertEquals(1, $response->json('kpi.active_deals'));
    }

    public function test_api_request_is_logged_in_api_logs(): void
    {
        $this->getJson('/api/v1/stats', $this->headers)->assertStatus(200);

        $this->assertDatabaseHas('api_logs', [
            'tenant_id' => $this->tenant->id,
            'method' => 'GET',
            'status_code' => 200,
        ]);
    }

    public function test_cross_tenant_api_access_returns_404(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Isolated Co',
            'slug' => 'isolated-co',
            'email' => 'isolated@test.com',
            'status' => 'active',
        ]);
        $otherLead = Lead::factory()->create(['tenant_id' => $otherTenant->id]);
        $otherDeal = Deal::factory()->create([
            'tenant_id' => $otherTenant->id,
            'lead_id' => $otherLead->id,
        ]);

        $this->getJson("/api/v1/deals/{$otherDeal->id}", $this->headers)->assertStatus(404);
    }

    public function test_public_web_form_renders_and_submits_lead(): void
    {
        $this->get('/forms/test-rest-api-v1-key')->assertStatus(200);

        $response = $this->post('/forms/test-rest-api-v1-key', [
            'first_name' => 'Web',
            'last_name' => 'Prospect',
            'phone' => '555-8888',
            'email' => 'webprospect@example.com',
            'property_address' => '100 Main St',
            'property_city' => 'Tampa',
            'property_state' => 'FL',
            'property_zip' => '33602',
            'utm_source' => 'google',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('leads', [
            'tenant_id' => $this->tenant->id,
            'first_name' => 'Web',
            'last_name' => 'Prospect',
            'lead_source' => 'ppc',
        ]);
        $this->assertDatabaseHas('properties', [
            'tenant_id' => $this->tenant->id,
            'city' => 'Tampa',
        ]);
    }

    public function test_public_web_form_returns_404_for_invalid_api_key(): void
    {
        $this->get('/forms/non-existent-key')->assertStatus(404);
    }
}
