<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_download_deal_document_from_other_tenantOperation
{
    // --- Deal Document cross-tenant isolation ---
    public function test_cannot_download_deal_document_from_other_tenant(): void
    {
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $documentB = \App\Models\DealDocument::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'filename' => 'secret-contract.pdf', 'original_name' => 'secret-contract.pdf', 'mime_type' => 'application/pdf', 'size' => 12345, 'path' => 'deals/' . $dealB->id . '/secret-contract.pdf']);
        $this->actingAs($this->adminUser);
        $response = $this->get("/pipeline/documents/{$documentB->id}/download");
        $response->assertStatus(404);
    }
}
