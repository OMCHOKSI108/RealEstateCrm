<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use Tests\TestCase;

class ClearDemoWorkspaceDataTest extends TestCase
{
    public function test_preview_does_not_delete_data(): void
    {
        $this->createTenantWithAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $lead = $this->createLead();

        $this->artisan('crm:clear-demo-data', ['--all-demo' => true])->assertSuccessful();

        $this->assertDatabaseHas('leads', ['id' => $lead->id]);
    }

    public function test_cleanup_keeps_company_admin_real_team_and_other_workspaces(): void
    {
        $admin = $this->createTenantWithAdmin([
            'branding_name' => 'My Agency', 'logo_path' => 'logos/agency.png',
            'custom_options' => ['demo_data_loaded' => true, 'workspace_profile_completed' => true],
        ], ['onboarding_completed' => true]);
        $lead = $this->createLead();
        $sample = $this->createUserWithRole('agent', ['email' => 'sarah.williams@demo.com']);
        $real = $this->createUserWithRole('agent', ['email' => 'colleague@example.com']);
        $other = Tenant::create(['name' => 'Live agency', 'slug' => 'live-agency', 'email' => 'live@example.com', 'status' => 'active']);
        $otherUser = User::factory()->create(['tenant_id' => $other->id, 'role_id' => $admin->role_id]);
        $otherLead = Lead::factory()->create(['tenant_id' => $other->id, 'agent_id' => $otherUser->id]);

        $this->artisan('crm:clear-demo-data', ['--all-demo' => true, '--force' => true])->assertSuccessful();

        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);
        $this->assertDatabaseMissing('users', ['id' => $sample->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'onboarding_completed' => true]);
        $this->assertDatabaseHas('users', ['id' => $real->id]);
        $this->assertDatabaseHas('leads', ['id' => $otherLead->id]);
        $this->assertSame('My Agency', $this->tenant->fresh()->branding_name);
        $this->assertSame('logos/agency.png', $this->tenant->fresh()->logo_path);
        $this->assertTrue($this->tenant->fresh()->custom_options['workspace_profile_completed']);
        $this->assertFalse($this->tenant->fresh()->hasDemoWorkspaceData());
    }

    public function test_unmarked_workspace_is_rejected_even_when_forced(): void
    {
        $this->createTenantWithAdmin();
        $lead = $this->createLead();

        $this->artisan('crm:clear-demo-data', ['--tenant' => [$this->tenant->id], '--force' => true])->assertFailed();

        $this->assertDatabaseHas('leads', ['id' => $lead->id]);
    }
}
