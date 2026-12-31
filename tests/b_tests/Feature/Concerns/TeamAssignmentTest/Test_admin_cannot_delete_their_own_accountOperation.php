<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_admin_cannot_delete_their_own_accountOperation
{
    public function test_admin_cannot_delete_their_own_account(): void
    {
        $this->actingAsAdmin();
        $other = $this->createUserWithRole('agent');
        $this->delete(route('settings.destroyAgent', $this->adminUser), ['reassign_to' => $other->id]);
        $this->assertDatabaseHas('users', ['id' => $this->adminUser->id]);
    }
}
