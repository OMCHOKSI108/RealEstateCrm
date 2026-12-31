<?php

namespace Tests\Feature;

use App\Models\AiLog;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiFeatureTest extends TestCase
{
    private function actingAsOnboardedAdmin(array $tenantOverrides = []): void
    {
        $this->actingAsAdmin($tenantOverrides);
        $this->adminUser->update(['onboarding_completed' => true]);
    }

    public function test_ai_returns_422_when_not_configured(): void
    {
        $this->actingAsOnboardedAdmin(['ai_enabled' => false]);
        $lead = $this->createLead();

        $this->postJson('/ai/draft-followup', [
            'lead_id' => $lead->id,
            'type' => 'sms',
        ])->assertStatus(422)
            ->assertJsonFragment(['error' => 'AI is not configured. Go to Settings > AI to set up.']);
    }

    public function test_ai_validates_required_inputs(): void
    {
        $this->actingAsOnboardedAdmin(['ai_enabled' => true, 'ai_provider' => 'openai', 'ai_api_key' => 'sk-test']);

        $this->postJson('/ai/draft-followup', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['lead_id', 'type']);

        $lead = $this->createLead();
        $this->postJson('/ai/draft-followup', [
            'lead_id' => $lead->id,
            'type' => 'invalid_channel',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['type']);
    }

    public function test_ai_draft_followup_happy_flow_with_mocked_provider(): void
    {
        $this->actingAsOnboardedAdmin([
            'ai_enabled' => true,
            'ai_provider' => 'openai',
            'ai_api_key' => 'sk-test-key',
            'ai_model' => 'gpt-4o-mini',
        ]);
        $lead = $this->createLead(['first_name' => 'Maria', 'last_name' => 'Lopez']);

        Http::fake([
            'https://api.openai.com/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Hi Maria, following up on your property!']],
                ],
                'usage' => ['total_tokens' => 42],
            ], 200),
        ]);

        $response = $this->postJson('/ai/draft-followup', [
            'lead_id' => $lead->id,
            'type' => 'sms',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Hi Maria, following up on your property!']);
    }

    public function test_ai_blocks_cross_tenant_lead_access(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Other AI Tenant',
            'slug' => 'other-ai-tenant',
            'email' => 'otherai@test.com',
            'status' => 'active',
        ]);
        $otherLead = Lead::factory()->create(['tenant_id' => $otherTenant->id]);

        $this->actingAsOnboardedAdmin([
            'ai_enabled' => true,
            'ai_provider' => 'openai',
            'ai_api_key' => 'sk-test-key',
        ]);

        $this->postJson('/ai/summarize-notes', [
            'lead_id' => $otherLead->id,
        ])->assertStatus(404);
    }

    public function test_field_scout_cannot_access_ai_endpoints(): void
    {
        $this->createTenantWithAdmin(['ai_enabled' => true]);
        $scout = $this->createUserWithRole('field_scout');
        $this->actingAs($scout);

        $lead = $this->createLead(['agent_id' => $scout->id]);

        $this->postJson('/ai/draft-followup', [
            'lead_id' => $lead->id,
            'type' => 'sms',
        ])->assertStatus(403);
    }

    public function test_ai_logs_index_restricted_to_admin(): void
    {
        $this->actingAsOnboardedAdmin();
        AiLog::create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->adminUser->id,
            'type' => 'deal_analysis',
            'prompt_summary' => 'Test prompt',
            'result' => 'Test response',
        ]);

        $this->get('/ai-history')->assertStatus(200);

        $agent = $this->createUserWithRole('acquisition_agent');
        $this->actingAs($agent);
        $this->get('/ai-history')->assertStatus(403);
    }

    public function test_stale_deal_alerts_command_runs_cleanly(): void
    {
        $this->createTenantWithAdmin();
        $lead = $this->createLead();
        Deal::factory()->create([
            'tenant_id' => $this->tenant->id,
            'lead_id' => $lead->id,
            'agent_id' => $this->adminUser->id,
            'stage' => 'prospecting',
            'updated_at' => now()->subDays(30),
        ]);

        $this->artisan('ai:stale-deal-alerts')->assertExitCode(0);
    }
}
