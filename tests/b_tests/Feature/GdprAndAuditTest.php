<?php

namespace Tests\Feature;

use App\Jobs\DispatchWebhook;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Webhook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GdprAndAuditTest extends TestCase
{
    private function actingAsOnboardedAdmin(array $tenantOverrides = []): void
    {
        $this->actingAsAdmin($tenantOverrides);
        $this->adminUser->update(['onboarding_completed' => true]);
    }

    public function test_admin_can_export_user_gdpr_data(): void
    {
        $this->actingAsOnboardedAdmin();
        $agent = $this->createUserWithRole('acquisition_agent');

        $response = $this->post('/settings/gdpr/export-user', [
            'user_id' => $agent->id,
        ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('application/json', $response->headers->get('Content-Type'));
    }

    public function test_admin_cannot_export_user_from_another_tenant(): void
    {
        $this->actingAsOnboardedAdmin();

        $otherTenant = Tenant::create([
            'name' => 'Foreign Tenant',
            'slug' => 'foreign-tenant-gdpr',
            'email' => 'foreign@test.com',
            'status' => 'active',
        ]);
        $foreignUser = User::factory()->create([
            'tenant_id' => $otherTenant->id,
            'role_id' => $this->adminUser->role_id,
        ]);

        $response = $this->post('/settings/gdpr/export-user', [
            'user_id' => $foreignUser->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_admin_can_anonymize_user_via_gdpr_delete_and_cannot_delete_self(): void
    {
        $this->actingAsOnboardedAdmin();
        $agent = $this->createUserWithRole('acquisition_agent', [
            'name' => 'Jane Agent',
            'email' => 'jane.agent@test.com',
        ]);

        // Cannot anonymize self
        $selfResponse = $this->post('/settings/gdpr/delete-user', [
            'user_id' => $this->adminUser->id,
            'confirm' => '1',
        ]);
        $selfResponse->assertRedirect();
        $selfResponse->assertSessionHas('error');

        // Can anonymize another user in same tenant
        $response = $this->post('/settings/gdpr/delete-user', [
            'user_id' => $agent->id,
            'confirm' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $agent->refresh();
        $this->assertFalse((bool) $agent->is_active);
        $this->assertEquals('Deleted User #' . $agent->id, $agent->name);
        $this->assertEquals('deleted-user-' . $agent->id . '@anonymized.local', $agent->email);
    }

    public function test_admin_can_export_contact_gdpr_data(): void
    {
        $this->actingAsOnboardedAdmin();
        $lead = $this->createLead(['first_name' => 'Export', 'last_name' => 'Contact']);

        $response = $this->post('/settings/gdpr/export-contact', [
            'lead_id' => $lead->id,
        ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('application/json', $response->headers->get('Content-Type'));
    }

    public function test_audit_log_access_and_export_restricted_to_admin(): void
    {
        $this->actingAsOnboardedAdmin();
        AuditLog::log('test.action');

        $this->get('/audit-log')->assertStatus(200);
        $this->get('/audit-log/export')->assertStatus(200);

        $agent = $this->createUserWithRole('acquisition_agent');
        $this->actingAs($agent);

        $this->get('/audit-log')->assertStatus(403);
    }

    public function test_error_logs_index_show_toggle_and_clear(): void
    {
        $this->actingAsOnboardedAdmin();

        $errorId = DB::table('error_logs')->insertGetId([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->adminUser->id,
            'level' => 'error',
            'message' => 'Test exception message',
            'exception_class' => 'RuntimeException',
            'file' => '/app/Test.php',
            'line' => 42,
            'is_resolved' => false,
            'created_at' => now(),
        ]);

        $this->get('/error-logs')->assertStatus(200);
        $this->get("/error-logs/{$errorId}")->assertStatus(200);

        $this->patch("/error-logs/{$errorId}/toggle")->assertRedirect();
        $this->assertTrue((bool) DB::table('error_logs')->where('id', $errorId)->value('is_resolved'));

        $this->delete('/error-logs/clear')->assertRedirect();
        $this->assertDatabaseMissing('error_logs', ['id' => $errorId]);
    }

    public function test_dispatch_webhook_sends_signed_payload_and_tracks_failures(): void
    {
        $this->createTenantWithAdmin();

        $webhook = Webhook::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'CRM Sync',
            'url' => 'https://example.test/webhook',
            'secret' => 'super-secret',
            'events' => ['lead.created'],
            'is_active' => true,
            'failure_count' => 0,
        ]);

        Http::fake([
            'https://example.test/webhook' => Http::response(['ok' => true], 200),
        ]);

        (new DispatchWebhook($webhook, 'lead.created', ['lead_id' => 123]))->handle();

        Http::assertSent(function ($request) {
            return $request->url() === 'https://example.test/webhook'
                && $request->hasHeader('X-Webhook-Signature')
                && $request->header('X-Webhook-Event')[0] === 'lead.created';
        });

        $this->assertEquals(0, $webhook->fresh()->failure_count);
        $this->assertNotNull($webhook->fresh()->last_triggered_at);
    }

    public function test_dispatch_webhook_auto_disables_after_10_failures(): void
    {
        $this->createTenantWithAdmin();

        $webhook = Webhook::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Failing Hook',
            'url' => 'https://example.test/fail',
            'events' => ['lead.created'],
            'is_active' => true,
            'failure_count' => 9,
        ]);

        Http::fake([
            'https://example.test/fail' => Http::response('Server Error', 500),
        ]);

        (new DispatchWebhook($webhook, 'lead.created', ['lead_id' => 123]))->handle();

        $webhook->refresh();
        $this->assertEquals(10, $webhook->failure_count);
        $this->assertFalse((bool) $webhook->is_active);
    }
}
