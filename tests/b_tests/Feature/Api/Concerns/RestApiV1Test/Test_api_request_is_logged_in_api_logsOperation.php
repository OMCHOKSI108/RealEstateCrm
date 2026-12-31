<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_api_request_is_logged_in_api_logsOperation
{
    public function test_api_request_is_logged_in_api_logs(): void
    {
        $this->getJson('/api/v1/stats', $this->headers)->assertStatus(200);
        $this->assertDatabaseHas('api_logs', ['tenant_id' => $this->tenant->id, 'method' => 'GET', 'status_code' => 200]);
    }
}
