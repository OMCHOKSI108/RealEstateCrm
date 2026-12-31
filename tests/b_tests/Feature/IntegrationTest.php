<?php

namespace Tests\Feature;

use App\Integrations\IntegrationManager;
use App\Models\Integration;
use App\Models\Tenant;
use Tests\TestCase;
class IntegrationTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\IntegrationTest\Test_integrations_tab_visible_in_settingsOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_admin_can_enable_2fa_enforcementOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_admin_can_disable_2fa_enforcementOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_2fa_enforcement_redirects_user_without_2faOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_2fa_enforcement_allows_user_with_2faOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_2fa_enforcement_allows_setup_routesOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_cannot_disable_2fa_when_enforcement_is_onOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_integration_manager_returns_totp_by_defaultOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_integration_manager_lists_available_2fa_driversOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_integration_crudOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_non_admin_cannot_access_security_settingsOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_sso_routes_existOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_sso_callback_rejects_invalid_stateOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_profile_shows_enforcement_message_when_2fa_requiredOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_admin_can_reset_2fa_for_userOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_non_admin_cannot_reset_2faOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_reset_2fa_shows_error_when_not_enabledOperation;
    use \Tests\Feature\Concerns\IntegrationTest\Test_team_table_shows_2fa_statusOperation;
}
