<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\OpenHouse;
use App\Models\OpenHouseAttendee;
use Tests\TestCase;
class OpenHouseManagementTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\OpenHouseManagementTest\ReAdminOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_admin_can_view_open_houses_indexOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_admin_can_create_open_houseOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_admin_can_view_open_house_detailOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_admin_can_update_open_houseOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_admin_can_delete_open_houseOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_add_attendee_creates_new_leadOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_add_attendee_matches_existing_lead_by_emailOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_remove_attendee_decrements_countOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_wholesale_tenant_cannot_access_open_housesOperation;
    use \Tests\Feature\Concerns\OpenHouseManagementTest\Test_validation_requires_property_and_dateOperation;
}
