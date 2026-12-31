<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_business_mode_switches_when_confirmedOperation
{
    public function test_business_mode_switches_when_confirmed(): void
    {
        $this->actingAsAdmin();
        $this->put(route('settings.updateBusinessMode'), ['business_mode' => 'realestate', 'confirmation' => 'SWITCH']);
        $this->assertSame('realestate', $this->tenant->fresh()->business_mode);
        $this->assertDatabaseHas('audit_log', ['action' => 'tenant.business_mode_changed']);
    }
}
