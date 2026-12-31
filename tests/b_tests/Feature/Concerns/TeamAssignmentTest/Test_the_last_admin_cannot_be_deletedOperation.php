<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_the_last_admin_cannot_be_deletedOperation
{
    public function test_the_last_admin_cannot_be_deleted(): void
    {
        $this->actingAsAdmin();
        $secondAdmin = $this->createUserWithRole('admin');
        // Acting as the second admin, the first is now deletable...
        $this->actingAs($secondAdmin);
        $this->delete(route('settings.destroyAgent', $this->adminUser), ['reassign_to' => $secondAdmin->id]);
        $this->assertDatabaseMissing('users', ['id' => $this->adminUser->id]);
        // ...but nobody can remove the one that remains.
        $agent = $this->createUserWithRole('agent');
        $this->actingAs($agent);
        $this->delete(route('settings.destroyAgent', $secondAdmin), ['reassign_to' => $agent->id]);
        $this->assertDatabaseHas('users', ['id' => $secondAdmin->id]);
    }
}
