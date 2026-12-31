<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use App\Models\Buyer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class RestApiV1Test extends \Tests\TestCase
{
    use \Tests\Feature\Api\Concerns\RestApiV1Test\SetUpOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_deals_api_crud_and_stagesOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_deals_api_validates_required_lead_idOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_buyers_api_crudOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_properties_api_crudOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_activities_api_index_and_storeOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_stats_api_returns_tenant_scoped_kpisOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_api_request_is_logged_in_api_logsOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_cross_tenant_api_access_returns_404Operation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_public_web_form_renders_and_submits_leadOperation;
    use \Tests\Feature\Api\Concerns\RestApiV1Test\Test_public_web_form_returns_404_for_invalid_api_keyOperation;
    private array $headers;
}
