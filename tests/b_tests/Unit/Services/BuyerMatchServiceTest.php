<?php

namespace Tests\Unit\Services;

use App\Models\Buyer;
use App\Models\Property;
use App\Models\Tenant;
use App\Services\BuyerMatchService;
use Tests\TestCase;
class BuyerMatchServiceTest extends \Tests\TestCase
{
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\SetUpOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\SetupDealWithPropertyOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_matches_buyer_by_zip_codeOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_matches_buyer_by_property_typeOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_matches_buyer_by_priceOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_perfect_match_scores_ninetyOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_no_match_excluded_from_resultsOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_matches_persisted_to_databaseOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_results_sorted_by_score_descendingOperation;
    use \Tests\Unit\Services\Concerns\BuyerMatchServiceTest\Test_only_matches_buyers_from_same_tenantOperation;
    private \App\Services\BuyerMatchService $service;
}
