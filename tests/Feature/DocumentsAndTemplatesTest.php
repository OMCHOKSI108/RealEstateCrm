<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\DocumentTemplate;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DocumentsAndTemplatesTest extends TestCase
{
    private function actingAsOnboardedAdmin(array $tenantOverrides = []): void
    {
        $this->actingAsAdmin($tenantOverrides);
        $this->adminUser->update(['onboarding_completed' => true]);
    }

    public function test_admin_can_crud_email_templates_and_non_admin_is_blocked(): void
    {
        $this->actingAsOnboardedAdmin();

        $this->get('/settings/email-templates')->assertStatus(200);

        $createResponse = $this->post('/settings/email-templates', [
            'name' => 'Offer Follow-Up',
            'subject' => 'Checking in on {{company}}',
            'body' => '<p>Hello {{name}}</p>',
        ]);

        $template = DB::table('email_templates')
            ->where('tenant_id', $this->tenant->id)
            ->where('name', 'Offer Follow-Up')
            ->first();

        $this->assertNotNull($template);
        $createResponse->assertRedirect(route('email-templates.edit', $template->id));

        $this->get("/settings/email-templates/{$template->id}/edit")->assertStatus(200);
        $this->get("/settings/email-templates/{$template->id}/preview")->assertStatus(200);

        $this->put("/settings/email-templates/{$template->id}", [
            'name' => 'Updated Offer Follow-Up',
            'subject' => 'Updated Subject',
            'body' => '<p>Updated</p>',
        ])->assertRedirect(route('email-templates.edit', $template->id));

        $this->assertDatabaseHas('email_templates', [
            'id' => $template->id,
            'name' => 'Updated Offer Follow-Up',
        ]);

        $this->delete("/settings/email-templates/{$template->id}")->assertRedirect();
        $this->assertDatabaseMissing('email_templates', ['id' => $template->id]);

        // Non-admin blocked
        $agent = $this->createUserWithRole('acquisition_agent');
        $this->actingAs($agent);
        $this->get('/settings/email-templates')->assertStatus(403);
    }

    public function test_email_template_cannot_be_viewed_across_tenants(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Template Other Co',
            'slug' => 'template-other-co',
            'email' => 'tpl@other.test',
            'status' => 'active',
        ]);
        $otherId = DB::table('email_templates')->insertGetId([
            'tenant_id' => $otherTenant->id,
            'name' => 'Secret Template',
            'subject' => 'Secret',
            'body' => '<p>Secret</p>',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAsOnboardedAdmin();
        $this->get("/settings/email-templates/{$otherId}/edit")->assertStatus(404);
    }

    public function test_document_template_crud_and_generation(): void
    {
        $this->actingAsOnboardedAdmin();

        $this->get('/document-templates')->assertStatus(200);
        $this->get('/document-templates/create')->assertStatus(200);

        $storeResponse = $this->post('/document-templates', [
            'name' => 'Purchase Agreement',
            'type' => 'purchase_agreement',
            'content' => '<h1>Agreement for {{seller_name}}</h1><p>Price: {{contract_price}}</p>',
            'is_default' => true,
        ]);

        $docTemplate = DocumentTemplate::where('name', 'Purchase Agreement')->firstOrFail();
        $storeResponse->assertRedirect(route('document-templates.index'));

        $lead = $this->createLead(['first_name' => 'Sam', 'last_name' => 'Seller']);
        $deal = Deal::factory()->create([
            'tenant_id' => $this->tenant->id,
            'lead_id' => $lead->id,
            'agent_id' => $this->adminUser->id,
            'contract_price' => 175000,
        ]);

        $genResponse = $this->post("/pipeline/{$deal->id}/documents/generate", [
            'template_id' => $docTemplate->id,
        ]);

        $genResponse->assertRedirect();
        $this->assertDatabaseHas('generated_documents', [
            'tenant_id' => $this->tenant->id,
            'template_id' => $docTemplate->id,
            'deal_id' => $deal->id,
        ]);
    }

    public function test_pdf_export_routes_render_for_authorized_roles(): void
    {
        $this->actingAsOnboardedAdmin();
        $this->createLead();

        $this->get('/reports/pdf/leads')->assertStatus(200);
        $this->get('/reports/pdf/pipeline')->assertStatus(200);
        $this->get('/reports/pdf/team')->assertStatus(200);

        $scout = $this->createUserWithRole('field_scout');
        $this->actingAs($scout);
        $this->get('/reports/pdf/pipeline')->assertStatus(403);
    }
}
