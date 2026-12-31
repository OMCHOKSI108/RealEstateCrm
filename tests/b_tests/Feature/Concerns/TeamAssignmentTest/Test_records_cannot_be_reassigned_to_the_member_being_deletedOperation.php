<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_records_cannot_be_reassigned_to_the_member_being_deletedOperation
{
    public function test_records_cannot_be_reassigned_to_the_member_being_deleted(): void
    {
        $this->actingAsAdmin();
        $member = $this->createUserWithRole('agent');
        $this->delete(route('settings.destroyAgent', $member), ['reassign_to' => $member->id])->assertSessionHasErrors('reassign_to');
        $this->assertDatabaseHas('users', ['id' => $member->id]);
    }
}
