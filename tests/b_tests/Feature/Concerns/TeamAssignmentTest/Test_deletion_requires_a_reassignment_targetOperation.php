<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_deletion_requires_a_reassignment_targetOperation
{
    public function test_deletion_requires_a_reassignment_target(): void
    {
        $this->actingAsAdmin();
        $member = $this->createUserWithRole('agent');
        $this->delete(route('settings.destroyAgent', $member))->assertSessionHasErrors('reassign_to');
        $this->assertDatabaseHas('users', ['id' => $member->id]);
    }
}
