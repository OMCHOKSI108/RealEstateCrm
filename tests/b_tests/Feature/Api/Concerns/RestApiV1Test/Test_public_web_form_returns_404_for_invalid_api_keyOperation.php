<?php

namespace Tests\Feature\Api\Concerns\RestApiV1Test;

trait Test_public_web_form_returns_404_for_invalid_api_keyOperation
{
    public function test_public_web_form_returns_404_for_invalid_api_key(): void
    {
        $this->get('/forms/non-existent-key')->assertStatus(404);
    }
}
