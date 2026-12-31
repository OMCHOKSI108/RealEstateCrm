<?php

namespace Tests\Feature\Concerns\WorkspaceOnboardingTest;

trait Test_default_seeder_never_creates_sample_workspaces_or_usersOperation
{
    public function test_default_seeder_never_creates_sample_workspaces_or_users(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertDatabaseCount('tenants', 0);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('deals', 0);
    }
}
