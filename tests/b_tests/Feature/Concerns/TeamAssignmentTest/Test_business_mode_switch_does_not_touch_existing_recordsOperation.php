<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_business_mode_switch_does_not_touch_existing_recordsOperation
{
    public function test_business_mode_switch_does_not_touch_existing_records(): void
    {
        $this->actingAsAdmin();
        $deal = $this->createDeal(['stage' => 'dispositions']);
        $this->put(route('settings.updateBusinessMode'), ['business_mode' => 'realestate', 'confirmation' => 'SWITCH']);
        // Data is deliberately left alone - the operator remaps it themselves.
        $this->assertSame('dispositions', \App\Models\Deal::find($deal->id)->stage);
    }
}
