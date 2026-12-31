<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Buyer;
use App\Models\BuyerTransaction;
use App\Models\Deal;
use App\Models\DealOffer;
use App\Models\Lead;
use App\Models\LeadList;
use App\Models\OpenHouse;
use App\Models\OpenHouseAttendee;
use App\Models\Property;
use App\Models\Role;
use App\Models\Showing;
use App\Models\Task;
use App\Models\TransactionChecklist;
use App\Models\User;
use App\Services\BuyerScoreService;
use Carbon\Carbon;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Seeder;
class DemoDataSeeder extends \Illuminate\Database\Seeder
{
    use \Database\Seeders\Concerns\DemoDataSeeder\RunOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\InitializeOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedTeamOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedLeadCohortsOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedDealsOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedBuyersOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedListsOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedSequencesOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedMatchesOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedRealEstateOperation;
    use \Database\Seeders\Concerns\DemoDataSeeder\SeedPluginOperation;
}
