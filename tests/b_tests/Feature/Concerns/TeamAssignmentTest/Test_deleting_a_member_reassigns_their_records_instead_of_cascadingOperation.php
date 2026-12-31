<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_deleting_a_member_reassigns_their_records_instead_of_cascadingOperation
{
    // ── Deleting a team member ───────────────────────────────
    public function test_deleting_a_member_reassigns_their_records_instead_of_cascading(): void
    {
        $this->actingAsAdmin();
        $member = $this->createUserWithRole('agent');
        $lead = $this->createLead(['agent_id' => $member->id]);
        $deal = $this->createDeal(['agent_id' => $member->id]);
        $response = $this->delete(route('settings.destroyAgent', $member), ['reassign_to' => $this->adminUser->id]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        // The cascade would have taken these with the user.
        $this->assertSame($this->adminUser->id, \App\Models\Lead::find($lead->id)?->agent_id);
        $this->assertSame($this->adminUser->id, \App\Models\Deal::find($deal->id)?->agent_id);
    }
}
