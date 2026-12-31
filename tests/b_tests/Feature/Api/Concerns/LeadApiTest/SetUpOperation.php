<?php

namespace Tests\Feature\Api\Concerns\LeadApiTest;

trait SetUpOperation
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->createTenantWithAdmin(['api_key' => 'test-api-key-for-leads', 'api_enabled' => true]);
        $this->headers = ['X-API-Key' => 'test-api-key-for-leads'];
    }
}
