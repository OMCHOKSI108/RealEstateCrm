<?php

namespace Tests\Feature;

use App\Models\Buyer;
use App\Models\Deal;
use App\Models\DealBuyerMatch;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BuyerPortalAndDispositionTest extends TestCase
{
    public function test_public_buyer_portal_returns_404_when_disabled_or_unknown(): void
    {
        $this->createTenantWithAdmin([
            'slug' => 'portal-disabled-co',
            'buyer_portal_enabled' => false,
        ]);

        $this->get('/p/portal-disabled-co')->assertStatus(404);
        $this->get('/p/non-existent-slug')->assertStatus(404);
    }

    public function test_public_buyer_portal_renders_and_registers_new_buyer(): void
    {
        $this->createTenantWithAdmin([
            'slug' => 'open-portal-co',
            'buyer_portal_enabled' => true,
        ]);

        $this->get('/p/open-portal-co')->assertStatus(200);

        $response = $this->post('/p/open-portal-co/register', [
            'first_name' => 'Cash',
            'last_name' => 'Buyer',
            'email' => 'cashbuyer@example.com',
            'phone' => '555-7777',
            'max_purchase_price' => 250000,
            'preferred_zip_codes' => '33101, 33102',
        ]);

        $response->assertRedirect(route('buyer-portal.registered', 'open-portal-co'));

        $this->assertDatabaseHas('buyers', [
            'tenant_id' => $this->tenant->id,
            'email' => 'cashbuyer@example.com',
            'first_name' => 'Cash',
        ]);
    }

    public function test_public_buyer_portal_rejects_duplicate_email_and_invalid_input(): void
    {
        $this->createTenantWithAdmin([
            'slug' => 'dup-portal-co',
            'buyer_portal_enabled' => true,
        ]);

        // Validation error (bad flow)
        $this->post('/p/dup-portal-co/register', [
            'first_name' => '',
            'email' => 'not-an-email',
        ])->assertSessionHasErrors(['first_name', 'last_name', 'email']);

        // Duplicate email (edge case)
        Buyer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'dup@example.com',
        ]);

        $this->post('/p/dup-portal-co/register', [
            'first_name' => 'Dup',
            'last_name' => 'Buyer',
            'email' => 'dup@example.com',
        ])->assertRedirect(route('buyer-portal.show', 'dup-portal-co'))
            ->assertSessionHasErrors(['email']);
    }

    public function test_disposition_room_show_update_status_and_mass_outreach(): void
    {
        Mail::fake();
        $this->actingAsAdmin(['business_mode' => 'wholesale']);
        $this->adminUser->update(['onboarding_completed' => true]);

        $lead = $this->createLead();
        Property::factory()->create([
            'tenant_id' => $this->tenant->id,
            'lead_id' => $lead->id,
            'address' => '500 Elm St',
        ]);
        $deal = Deal::factory()->create([
            'tenant_id' => $this->tenant->id,
            'lead_id' => $lead->id,
            'agent_id' => $this->adminUser->id,
            'stage' => 'dispositions',
            'contract_price' => 140000,
        ]);
        $buyer = Buyer::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'matched@buyer.test',
        ]);
        $match = DealBuyerMatch::create([
            'deal_id' => $deal->id,
            'buyer_id' => $buyer->id,
            'match_score' => 92,
            'outreach_status' => 'pending',
        ]);

        $this->get("/disposition/{$deal->id}")->assertStatus(200);

        // Update outreach status
        $this->putJson("/disposition/{$match->id}/status", [
            'outreach_status' => 'interested',
            'buyer_notes' => 'Requested walkthrough.',
        ])->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals('interested', $match->fresh()->outreach_status);
        $this->assertNotNull($match->fresh()->last_contacted_at);

        // Reset to pending and test mass email outreach
        $match->update(['outreach_status' => 'pending']);

        $this->post("/disposition/{$deal->id}/mass-outreach", [
            'channel' => 'email',
            'match_ids' => [$match->id],
        ])->assertStatus(200);
    }

    public function test_disposition_room_blocks_cross_tenant_match_update(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Other Dispo Co',
            'slug' => 'other-dispo-co',
            'email' => 'dispo@other.test',
            'status' => 'active',
        ]);
        $otherLead = Lead::factory()->create(['tenant_id' => $otherTenant->id]);
        $otherDeal = Deal::factory()->create([
            'tenant_id' => $otherTenant->id,
            'lead_id' => $otherLead->id,
        ]);
        $otherBuyer = Buyer::factory()->create(['tenant_id' => $otherTenant->id]);
        $otherMatch = DealBuyerMatch::create([
            'deal_id' => $otherDeal->id,
            'buyer_id' => $otherBuyer->id,
            'match_score' => 80,
            'outreach_status' => 'pending',
        ]);

        $this->actingAsAdmin(['business_mode' => 'wholesale']);
        $this->adminUser->update(['onboarding_completed' => true]);

        $this->putJson("/disposition/{$otherMatch->id}/status", [
            'outreach_status' => 'contacted',
        ])->assertStatus(403);
    }
}
