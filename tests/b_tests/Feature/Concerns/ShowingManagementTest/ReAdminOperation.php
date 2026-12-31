<?php

namespace Tests\Feature\Concerns\ShowingManagementTest;

trait ReAdminOperation
{
    private function reAdmin(): self
    {
        return $this->actingAsAdmin(['business_mode' => 'realestate']);
    }
}
