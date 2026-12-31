<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\Buyer;
use App\Models\Lead;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\BaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Faker\Factory as FakerFactory;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
class InstallerService extends \App\Core\BaseService
{
    use \App\Services\Concerns\InstallerService\EnsureEnvFileExists;
    use \App\Services\Concerns\InstallerService\UpdateEnvValues;
    use \App\Services\Concerns\InstallerService\SyncRuntimeDatabaseConfig;
    use \App\Services\Concerns\InstallerService\LoadEnvValues;
    use \App\Services\Concerns\InstallerService\ShouldGenerateAppKey;
    use \App\Services\Concerns\InstallerService\InstallApplication;
    use \App\Services\Concerns\InstallerService\TenantHasDemoData;
    public const PLACEHOLDER_APP_KEY = \App\Support\Constants::INSTALLER_SERVICE_PLACEHOLDER_APP_KEY;
}
