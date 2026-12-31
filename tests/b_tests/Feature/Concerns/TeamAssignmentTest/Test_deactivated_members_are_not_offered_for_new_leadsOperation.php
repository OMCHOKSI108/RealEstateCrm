<?php

namespace Tests\Feature\Concerns\TeamAssignmentTest;

trait Test_deactivated_members_are_not_offered_for_new_leadsOperation
{
    public function test_deactivated_members_are_not_offered_for_new_leads(): void
    {
        $this->actingAsAdmin();
        $this->createUserWithRole('agent', ['is_active' => false]);
        $agents = $this->get('/leads/create')->viewData('agents');
        $this->assertTrue($agents->every(fn($a) => (bool) $a->is_active));
    }
}
