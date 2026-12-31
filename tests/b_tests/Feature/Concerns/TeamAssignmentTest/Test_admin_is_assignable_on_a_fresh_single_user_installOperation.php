<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_admin_is_assignable_on_a_fresh_single_user_installOperation
{
    // ── Assignment dropdown ──────────────────────────────────
    public function test_admin_is_assignable_on_a_fresh_single_user_install(): void
    {
        $this->actingAsAdmin();
        $response = $this->get('/leads/create');
        $response->assertStatus(200);
        $agents = $response->viewData('agents');
        $this->assertTrue($agents->contains('id', $this->adminUser->id), 'The admin must be selectable, otherwise a fresh install cannot create its first lead.');
    }
}
