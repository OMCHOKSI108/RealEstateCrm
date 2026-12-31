<?php

namespace Tests\Feature\Concerns\TenantIsolationTest;

trait Test_cannot_upload_document_to_other_tenant_dealOperation
{
    public function test_cannot_upload_document_to_other_tenant_deal(): void
    {
        $leadB = \App\Models\Lead::factory()->create(['tenant_id' => $this->tenantB->id, 'agent_id' => $this->userB->id]);
        $dealB = \App\Models\Deal::factory()->create(['tenant_id' => $this->tenantB->id, 'lead_id' => $leadB->id, 'agent_id' => $this->userB->id]);
        $this->actingAs($this->adminUser);
        $file = \Illuminate\Http\UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf');
        $response = $this->post("/pipeline/{$dealB->id}/documents", ['document' => $file]);
        $response->assertStatus(404);
        $this->assertEquals(0, \App\Models\DealDocument::withoutGlobalScopes()->where('deal_id', $dealB->id)->count());
    }
}
