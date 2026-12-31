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
class WorkspaceOnboardingTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_incomplete_admin_cannot_bypass_setup_by_opening_dashboardOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_legacy_demo_admin_is_prompted_even_if_old_onboarding_was_skippedOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_login_redirects_new_admin_to_setupOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_admin_can_save_company_and_logo_without_creating_business_dataOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_company_name_is_required_and_invalid_logo_is_rejectedOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_setup_cannot_finish_or_skip_without_company_profileOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_setup_can_finish_with_one_admin_and_no_leadsOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_non_admin_cannot_configure_company_or_remove_dataOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_team_creation_supports_own_custom_role_and_returns_to_setupOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_team_creation_rejects_roles_from_another_tenantOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_demo_removal_requires_confirmation_and_current_passwordOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_demo_removal_preserves_admin_real_users_and_other_tenantsOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_demo_removal_is_unavailable_for_real_workspacesOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_default_seeder_never_creates_sample_workspaces_or_usersOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_admin_can_update_own_name_and_navigate_back_between_stepsOperation;
    use \Tests\Feature\Concerns\WorkspaceOnboardingTest\Test_demo_removal_replaces_demo_admin_placeholder_nameOperation;
}
