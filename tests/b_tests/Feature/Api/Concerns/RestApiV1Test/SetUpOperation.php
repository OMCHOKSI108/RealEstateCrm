<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait SetUpOperation
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->createTenantWithAdmin(['api_key' => 'test-rest-api-v1-key', 'api_enabled' => true]);
        $this->headers = ['X-API-Key' => 'test-rest-api-v1-key'];
    }
}
