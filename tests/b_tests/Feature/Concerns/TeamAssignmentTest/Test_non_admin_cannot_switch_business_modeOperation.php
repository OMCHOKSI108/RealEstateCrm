<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_non_admin_cannot_switch_business_modeOperation
{
    public function test_non_admin_cannot_switch_business_mode(): void
    {
        $this->createTenantWithAdmin();
        $this->actingAsRole('agent');
        $this->put(route('settings.updateBusinessMode'), ['business_mode' => 'realestate', 'confirmation' => 'SWITCH']);
        $this->assertSame('wholesale', $this->tenant->fresh()->business_mode);
    }
}
