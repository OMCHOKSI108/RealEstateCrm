<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkspaceOnboardingTest extends TestCase
{
    public function test_incomplete_admin_cannot_bypass_setup_by_opening_dashboard(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('onboarding.index'));
        $this->get('/onboarding')->assertOk()->assertSee('Company name')->assertSee('Company logo');
    }

    public function test_legacy_demo_admin_is_prompted_even_if_old_onboarding_was_skipped(): void
    {
        $admin = $this->createTenantWithAdmin([
            'slug' => 'apex-wholesale', 'email' => 'admin@demo.com',
        ], ['onboarding_completed' => true]);
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('onboarding.index'));
        $this->get('/onboarding')->assertSee('Remove demo data');
    }

    public function test_login_redirects_new_admin_to_setup(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('onboarding.index'));
    }

    public function test_admin_can_save_company_and_logo_without_creating_business_data(): void
    {
        Storage::fake('public');
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->put('/onboarding/company', [
            'company_name' => 'Acme Realty', 'timezone' => 'Asia/Kolkata', 'currency' => 'INR',
            'logo' => UploadedFile::fake()->image('company.png'),
        ])->assertRedirect(route('onboarding.index', ['step' => 2]));
        $tenant = $admin->tenant->fresh();
        $this->assertSame('Acme Realty', $tenant->branding_name);
        $this->assertSame('Acme Realty', $tenant->name);
        Storage::disk('public')->assertExists($tenant->logo_path);
        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('deals', 0);
        $this->assertDatabaseCount('buyers', 0);
    }

    public function test_company_name_is_required_and_invalid_logo_is_rejected(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->put('/onboarding/company', [
            'timezone' => 'Invalid/Timezone', 'currency' => 'INVALID',
            'logo' => UploadedFile::fake()->create('file.pdf', 20, 'application/pdf'),
        ])->assertSessionHasErrors(['company_name', 'timezone', 'currency', 'logo']);
    }

    public function test_setup_cannot_finish_or_skip_without_company_profile(): void
    {
        $admin = $this->createTenantWithAdmin([], ['onboarding_completed' => false]);
        $this->actingAs($admin)->post('/onboarding/complete')->assertSessionHasErrors('company_name');
        $this->post('/onboarding/skip')->assertSessionHasErrors('company_name');
        $this->assertFalse($admin->fresh()->onboarding_completed);
    }

    public function test_setup_can_finish_with_one_admin_and_no_leads(): void
    {
        $admin = $this->createTenantWithAdmin([
            'custom_options' => ['workspace_profile_completed' => true],
        ], ['onboarding_completed' => false]);
        $this->actingAs($admin)->post('/onboarding/complete')->assertRedirect('/dashboard');
        $this->assertTrue($admin->fresh()->onboarding_completed);
        $this->get('/dashboard')->assertOk()->assertSee('Your workspace starts here');
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_non_admin_cannot_configure_company_or_remove_data(): void
    {
        $this->actingAsRole('agent');
        $this->get('/onboarding')->assertForbidden();
        $this->put('/onboarding/company', ['company_name' => 'Changed'])->assertForbidden();
        $this->post('/onboarding/remove-demo')->assertForbidden();
    }

    public function test_team_creation_supports_own_custom_role_and_returns_to_setup(): void
    {
        $this->actingAsAdmin();
        $this->tenant->update(['notification_preferences' => ['team_member_invited' => false]]);
        $role = Role::create([
            'name' => 'workspace_assistant', 'display_name' => 'Workspace Assistant',
            'tenant_id' => $this->tenant->id, 'is_system' => false,
        ]);
        $this->post('/onboarding/team', [
            'name' => 'New Colleague', 'email' => 'colleague@example.com',
            'password' => 'strong-password', 'role_id' => $role->id,
        ])->assertRedirect(route('onboarding.index', ['step' => 2]));
        $this->assertDatabaseHas('users', ['email' => 'colleague@example.com', 'tenant_id' => $this->tenant->id, 'role_id' => $role->id]);
    }

    public function test_team_creation_rejects_roles_from_another_tenant(): void
    {
        $this->actingAsAdmin();
        $other = Tenant::create(['name' => 'Other', 'slug' => 'other-role', 'email' => 'other@example.com', 'status' => 'active']);
        $role = Role::create(['name' => 'other_private', 'display_name' => 'Private', 'tenant_id' => $other->id, 'is_system' => false]);
        $this->post('/onboarding/team', [
            'name' => 'Wrong Role', 'email' => 'wrong@example.com', 'password' => 'strong-password', 'role_id' => $role->id,
        ])->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'wrong@example.com']);
    }

    public function test_demo_removal_requires_confirmation_and_current_password(): void
    {
        $this->actingAsAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $lead = $this->createLead();
        $this->post('/onboarding/remove-demo', ['confirmation' => 'YES', 'password' => 'wrong'])
            ->assertSessionHasErrors(['confirmation', 'password']);
        $this->assertDatabaseHas('leads', ['id' => $lead->id]);
    }

    public function test_demo_removal_preserves_admin_real_users_and_other_tenants(): void
    {
        $this->actingAsAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $lead = $this->createLead();
        $deal = $this->createDeal(['lead_id' => $lead->id]);
        $demoUser = $this->createUserWithRole('agent', ['email' => 'sarah.williams@demo.com']);
        $realUser = $this->createUserWithRole('agent', ['email' => 'real@example.com']);
        $other = Tenant::create(['name' => 'Other', 'slug' => 'other-data', 'email' => 'other@example.com', 'status' => 'active']);
        $otherUser = User::factory()->create(['tenant_id' => $other->id, 'role_id' => $this->adminUser->role_id]);
        $otherLead = Lead::factory()->create(['tenant_id' => $other->id, 'agent_id' => $otherUser->id]);
        $this->post('/onboarding/remove-demo', ['confirmation' => 'REMOVE DEMO', 'password' => 'password'])
            ->assertRedirect(route('onboarding.index'));
        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);
        $this->assertDatabaseMissing('deals', ['id' => $deal->id]);
        $this->assertDatabaseMissing('users', ['id' => $demoUser->id]);
        $this->assertDatabaseHas('users', ['id' => $realUser->id]);
        $this->assertDatabaseHas('users', ['id' => $this->adminUser->id]);
        $this->assertDatabaseHas('leads', ['id' => $otherLead->id]);
        $this->assertFalse($this->tenant->fresh()->hasDemoWorkspaceData());
    }

    public function test_demo_removal_is_unavailable_for_real_workspaces(): void
    {
        $this->actingAsAdmin();
        $this->post('/onboarding/remove-demo', ['confirmation' => 'REMOVE DEMO', 'password' => 'password'])
            ->assertForbidden();
    }

    public function test_default_seeder_never_creates_sample_workspaces_or_users(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('tenants', 0);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('deals', 0);
    }

    public function test_admin_can_update_own_name_and_navigate_back_between_steps(): void
    {
        $admin = $this->createTenantWithAdmin([
            'custom_options' => ['workspace_profile_completed' => true],
        ], ['name' => 'Marcus Johnson', 'onboarding_completed' => false]);

        $this->actingAs($admin)->get('/onboarding?step=1')
            ->assertOk()
            ->assertSee('Your name')
            ->assertDontSee('value="Marcus Johnson"', false);

        $this->put('/onboarding/company', [
            'admin_name' => 'Om Choksi',
            'company_name' => 'Insula Realty',
            'timezone' => 'Asia/Kolkata',
            'currency' => 'INR',
        ])->assertRedirect(route('onboarding.index', ['step' => 2]));

        $this->assertSame('Om Choksi', $admin->fresh()->name);

        $this->get('/onboarding?step=2')
            ->assertOk()
            ->assertSee('Back to company')
            ->assertSee('Edit name')
            ->assertSee('Om Choksi');

        $this->get('/onboarding?step=3')
            ->assertOk()
            ->assertSee('Back to team');
    }

    public function test_demo_removal_replaces_demo_admin_placeholder_name(): void
    {
        $this->actingAsAdmin(['custom_options' => ['demo_data_loaded' => true]]);
        $this->adminUser->update(['name' => 'Marcus Johnson']);

        $this->post('/onboarding/remove-demo', ['confirmation' => 'REMOVE DEMO', 'password' => 'password'])
            ->assertRedirect(route('onboarding.index'));

        $this->assertSame('Super Admin', $this->adminUser->fresh()->name);
    }
}
