<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;
class AdminClientClusterMapTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_authorized_admin_can_retrieve_clustersOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_unauthenticated_requests_are_rejectedOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_non_admin_users_are_forbiddenOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_clients_from_another_tenant_are_never_includedOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_duplicate_clients_are_not_double_countedOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_missing_coordinates_are_excluded_from_clusters_and_counted_in_summaryOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_empty_datasets_return_valid_empty_resultsOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_invalid_parameters_return_validation_errorsOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_viewport_filtering_returns_only_applicable_clustersOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_status_and_assigned_user_filtersOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_summary_counts_consistencyOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_limit_capping_and_has_moreOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_antimeridian_crossing_bounding_boxOperation;
    use \Tests\Feature\Concerns\AdminClientClusterMapTest\Test_admin_map_page_renders_cleanlyOperation;
}
