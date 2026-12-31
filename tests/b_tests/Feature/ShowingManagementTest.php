<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Showing;
use Tests\TestCase;
class ShowingManagementTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\ShowingManagementTest\ReAdminOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_admin_can_view_showings_indexOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_admin_can_view_create_showing_formOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_admin_can_create_showingOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_showing_creates_activity_on_leadOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_admin_can_view_showing_detailOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_admin_can_update_showingOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_admin_can_delete_showingOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_agent_can_only_see_own_showingsOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_validation_requires_property_and_dateOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_wholesale_tenant_cannot_access_showingsOperation;
    use \Tests\Feature\Concerns\ShowingManagementTest\Test_showing_filters_by_statusOperation;
}
