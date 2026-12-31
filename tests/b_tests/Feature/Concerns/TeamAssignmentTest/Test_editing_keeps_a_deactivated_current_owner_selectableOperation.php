<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_editing_keeps_a_deactivated_current_owner_selectableOperation
{
    public function test_editing_keeps_a_deactivated_current_owner_selectable(): void
    {
        $this->actingAsAdmin();
        $member = $this->createUserWithRole('agent');
        $lead = $this->createLead(['agent_id' => $member->id]);
        $member->update(['is_active' => false]);
        $agents = $this->get("/leads/{$lead->id}/edit")->viewData('agents');
        $this->assertTrue($agents->contains('id', $member->id), 'A deactivated owner must stay selectable or saving the form silently reassigns the lead.');
    }
}
