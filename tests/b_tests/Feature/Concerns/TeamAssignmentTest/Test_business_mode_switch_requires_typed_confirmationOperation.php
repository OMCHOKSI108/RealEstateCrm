<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_business_mode_switch_requires_typed_confirmationOperation
{
    // ── Business mode switch ─────────────────────────────────
    public function test_business_mode_switch_requires_typed_confirmation(): void
    {
        $this->actingAsAdmin();
        $this->put(route('settings.updateBusinessMode'), ['business_mode' => 'realestate', 'confirmation' => 'yes']);
        $this->assertSame('wholesale', $this->tenant->fresh()->business_mode);
    }
}
