<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_deleting_a_member_frees_their_email_for_reuseOperation
{
    public function test_deleting_a_member_frees_their_email_for_reuse(): void
    {
        $this->actingAsAdmin();
        $member = $this->createUserWithRole('agent', ['email' => 'reused@example.com']);
        $this->delete(route('settings.destroyAgent', $member), ['reassign_to' => $this->adminUser->id]);
        $response = $this->post(route('settings.inviteAgent'), ['name' => 'Second Attempt', 'email' => 'reused@example.com', 'password' => 'password123', 'role_id' => \App\Models\Role::where('name', 'agent')->first()->id]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'reused@example.com', 'name' => 'Second Attempt']);
    }
}
