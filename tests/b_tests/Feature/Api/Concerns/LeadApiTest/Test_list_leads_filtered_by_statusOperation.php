<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait Test_list_leads_filtered_by_statusOperation
{
    public function test_list_leads_filtered_by_status(): void
    {
        $this->createLead(['status' => 'new']);
        $this->createLead(['status' => 'dead']);
        $response = $this->getJson('/api/v1/leads?status=new', $this->headers);
        $response->assertStatus(200);
    }
}
