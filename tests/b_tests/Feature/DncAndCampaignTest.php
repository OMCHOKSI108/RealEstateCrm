<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\DoNotContact;
use App\Models\Tenant;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DncAndCampaignTest extends TestCase
{
    private function actingAsOnboardedAdmin(array $tenantOverrides = []): void
    {
        $this->actingAsAdmin($tenantOverrides);
        $this->adminUser->update(['onboarding_completed' => true]);
    }

    public function test_dnc_crud_validation_and_csv_import(): void
    {
        $this->actingAsOnboardedAdmin();

        $this->get('/settings/dnc')->assertStatus(200);

        // Bad flow: neither phone nor email provided
        $this->post('/settings/dnc', [
            'reason' => 'No contact info',
        ])->assertSessionHasErrors(['phone', 'email']);

        // Happy flow: add DNC entry
        $this->post('/settings/dnc', [
            'phone' => '555-999-0000',
            'email' => 'optout@example.com',
            'reason' => 'Requested opt-out',
        ])->assertRedirect(route('dnc.index'));

        $this->assertDatabaseHas('do_not_contact_list', [
            'tenant_id' => $this->tenant->id,
            'phone' => '555-999-0000',
            'email' => 'optout@example.com',
        ]);

        // CSV bulk import
        $csvContent = "phone,email\n555-111-2222,csv1@example.com\n555-333-4444,csv2@example.com\n";
        $file = UploadedFile::fake()->createWithContent('dnc.csv', $csvContent);

        $this->post('/settings/dnc/import', ['file' => $file])->assertRedirect();

        $this->assertDatabaseHas('do_not_contact_list', [
            'tenant_id' => $this->tenant->id,
            'email' => 'csv1@example.com',
        ]);

        // Delete DNC entry
        $entry = DoNotContact::where('email', 'optout@example.com')->firstOrFail();
        $this->delete("/settings/dnc/{$entry->id}")->assertRedirect();
        $this->assertDatabaseMissing('do_not_contact_list', ['id' => $entry->id]);
    }

    public function test_campaign_crud_and_date_validation(): void
    {
        $this->actingAsOnboardedAdmin();

        $this->get('/campaigns')->assertStatus(200);
        $this->get('/campaigns/create')->assertStatus(200);

        // Bad flow: end_date before start_date
        $this->post('/campaigns', [
            'name' => 'Invalid Dates Campaign',
            'type' => 'ppc',
            'status' => 'draft',
            'start_date' => '2026-05-10',
            'end_date' => '2026-05-01',
        ])->assertSessionHasErrors(['end_date']);

        // Happy flow
        $this->post('/campaigns', [
            'name' => 'Q2 Direct Mail',
            'type' => 'direct_mail',
            'status' => 'active',
            'budget' => 5000,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-31',
        ])->assertRedirect();

        $campaign = Campaign::where('name', 'Q2 Direct Mail')->firstOrFail();

        $this->get("/campaigns/{$campaign->id}")->assertStatus(200);
        $this->get("/campaigns/{$campaign->id}/edit")->assertStatus(200);

        $this->put("/campaigns/{$campaign->id}", [
            'name' => 'Q2 Direct Mail Updated',
            'type' => 'direct_mail',
            'status' => 'paused',
            'budget' => 6000,
        ])->assertRedirect();

        $this->assertDatabaseHas('campaigns', [
            'id' => $campaign->id,
            'name' => 'Q2 Direct Mail Updated',
            'status' => 'paused',
        ]);

        $this->delete("/campaigns/{$campaign->id}")->assertRedirect();
        $this->assertDatabaseMissing('campaigns', ['id' => $campaign->id]);
    }

    public function test_campaign_tenant_isolation(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Campaign Other Co',
            'slug' => 'campaign-other-co',
            'email' => 'camp@other.test',
            'status' => 'active',
        ]);
        $otherCampaign = Campaign::create([
            'tenant_id' => $otherTenant->id,
            'name' => 'Foreign Campaign',
            'type' => 'ppc',
            'status' => 'active',
        ]);

        $this->actingAsOnboardedAdmin();
        $this->get("/campaigns/{$otherCampaign->id}")->assertStatus(404);
    }
}
