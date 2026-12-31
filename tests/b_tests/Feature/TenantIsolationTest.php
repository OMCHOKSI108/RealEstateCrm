<?php

namespace Tests\Feature;

use App\Models\Buyer;
use App\Models\Deal;
use App\Models\DealDocument;
use App\Models\DealOffer;
use App\Models\Lead;
use App\Models\OpenHouse;
use App\Models\OpenHouseAttendee;
use App\Models\Role;
use App\Models\Showing;
use App\Models\Tenant;
use App\Models\TransactionChecklist;
use App\Models\User;
use Tests\TestCase;
class TenantIsolationTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\TenantIsolationTest\SetUpOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_admin_cannot_see_other_tenant_leadsOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_admin_cannot_see_other_tenant_dealsOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_admin_cannot_see_other_tenant_buyersOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_view_lead_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_update_lead_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_delete_lead_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_settings_only_shows_own_tenant_teamOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_view_showing_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_view_open_house_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_modify_offer_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_showings_index_excludes_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_download_deal_document_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_upload_document_to_other_tenant_dealOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_deal_document_scoped_query_excludes_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_update_checklist_item_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_delete_checklist_item_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_add_checklist_item_to_other_tenant_dealOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_create_checklist_on_other_tenant_dealOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_checklist_scoped_query_excludes_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_add_attendee_to_other_tenant_open_houseOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_remove_attendee_from_other_tenant_open_houseOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_update_other_tenant_open_houseOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_delete_other_tenant_open_houseOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_open_house_index_excludes_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_update_showing_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_delete_showing_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_update_showing_status_and_feedback_cross_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_accept_offer_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_reject_offer_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_counter_offer_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_delete_offer_from_other_tenantOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_cannot_create_offer_on_other_tenant_dealOperation;
    use \Tests\Feature\Concerns\TenantIsolationTest\Test_offer_scoped_query_excludes_other_tenantOperation;
    private \App\Models\Tenant $tenantB;
    private \App\Models\User $userB;
}
