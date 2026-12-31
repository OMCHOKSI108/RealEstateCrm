<?php

namespace Tests\Unit\Services\Concerns\BuyerMatchServiceTest;

trait SetUpOperation
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new \App\Services\BuyerMatchService();
        $this->actingAsAdmin();
    }
}
