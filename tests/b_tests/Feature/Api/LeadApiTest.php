<?php

namespace Tests\Feature\Api;

use App\Models\Lead;
use App\Models\Tenant;
use Tests\TestCase;
class LeadApiTest extends \Tests\TestCase
{
    use \Tests\Feature\Api\Concerns\LeadApiTest\SetUpOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_list_leadsOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_list_leads_filtered_by_statusOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_via_apiOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_with_propertyOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_detects_duplicate_by_phoneOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_detects_duplicate_by_emailOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_validates_required_fieldsOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_resolves_utm_source_to_ppcOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_create_lead_defaults_source_to_apiOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_show_lead_via_apiOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_show_lead_from_other_tenant_returns_404Operation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_update_lead_via_apiOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_update_lead_validates_statusOperation;
    use \Tests\Feature\Api\Concerns\LeadApiTest\Test_only_own_tenant_leads_listedOperation;
    private array $headers;
}
