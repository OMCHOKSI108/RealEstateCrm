<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_deal_document_scoped_query_excludes_other_tenantOperation
{
    public function test_deal_document_scoped_query_excludes_other_tenant(): void
    {
        // Create document for tenant A
        $dealA = $this->createDeal();
        \App\Models\DealDocument::create(['tenant_id' => $this->tenant->id, 'deal_id' => $dealA->id, 'filename' => 'tenantA-doc.pdf', 'original_name' => 'tenantA-doc.pdf', 'mime_type' => 'application/pdf', 'size' => 100, 'path' => 'deals/' . $dealA->id . '/tenantA-doc.pdf']);
        // Create document for tenant B
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        \App\Models\DealDocument::create(['tenant_id' => $this->tenantB->id, 'deal_id' => $dealB->id, 'filename' => 'tenantB-doc.pdf', 'original_name' => 'tenantB-doc.pdf', 'mime_type' => 'application/pdf', 'size' => 200, 'path' => 'deals/' . $dealB->id . '/tenantB-doc.pdf']);
        $this->actingAs($this->adminUser);
        // Scoped query should only return tenant A's documents
        $documents = \App\Models\DealDocument::all();
        $this->assertCount(1, $documents);
        $this->assertEquals('tenantA-doc.pdf', $documents->first()->filename);
    }
}
