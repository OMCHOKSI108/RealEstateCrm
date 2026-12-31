<?php

namespace Tests\Feature\Concerns\OpenHouseManagementTest;

trait ReAdminOperation
{
    private function reAdmin(): self
    {
        return $this->actingAsAdmin(['business_mode' => 'realestate']);
    }
}
