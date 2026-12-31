<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
/**
 * Redistributes existing demo data across Oct 2025 - Mar 2026
 * to create a realistic, visually appealing dashboard for screenshots.
 */
class DemoDateDistributionSeeder extends \Illuminate\Database\Seeder
{
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RunOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RandomDateInRangeOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\WeightedRandomOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\InitializeOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RedistributeRedistributeLeadsacrossmonthswithgrowthcurveOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RedistributeRedistributeDealsacrossmonthsOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RedistributeRedistributeActivitiesacrossfulldaterangeOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RedistributeRedistributeTasksOperation;
    use \Database\Seeders\Concerns\DemoDateDistributionSeeder\RedistributeUpdatePropertiescreatedattomatchtheirleadsOperation;
}
