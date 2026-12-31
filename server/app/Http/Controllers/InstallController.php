<?php

namespace App\Http\Controllers;

use App\Services\UpdateManagerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
class InstallController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\InstallController\Index;
    use \App\Http\Controllers\Concerns\InstallController\Requirements;
    use \App\Http\Controllers\Concerns\InstallController\DetectEnvironment;
    use \App\Http\Controllers\Concerns\InstallController\Database;
    use \App\Http\Controllers\Concerns\InstallController\SaveDatabase;
    use \App\Http\Controllers\Concerns\InstallController\Setup;
    use \App\Http\Controllers\Concerns\InstallController\Install;
    use \App\Http\Controllers\Concerns\InstallController\Complete;
    use \App\Http\Controllers\Concerns\InstallController\CreateInitialSnapshot;
    use \App\Http\Controllers\Concerns\InstallController\IsInstalled;
    use \App\Http\Controllers\Concerns\InstallController\EnsureEnvFileExists;
    use \App\Http\Controllers\Concerns\InstallController\SetEnvValue;
    use \App\Http\Controllers\Concerns\InstallController\EnvironmentChecks;
    use \App\Http\Controllers\Concerns\InstallController\EnvironmentRemediation;
    use \App\Http\Controllers\Concerns\InstallController\PermissionChecks;
    use \App\Http\Controllers\Concerns\InstallController\DetectWebServerIdentity;
    use \App\Http\Controllers\Concerns\InstallController\PathMetadata;
    use \App\Http\Controllers\Concerns\InstallController\ResolveOwnerName;
    use \App\Http\Controllers\Concerns\InstallController\ResolveGroupName;
    use \App\Http\Controllers\Concerns\InstallController\EnvWritableDetail;
    use \App\Http\Controllers\Concerns\InstallController\EnvWritableRemediation;
    use \App\Http\Controllers\Concerns\InstallController\FolderPermissionDetail;
    use \App\Http\Controllers\Concerns\InstallController\FolderPermissionRemediation;
    use \App\Http\Controllers\Concerns\InstallController\DetectAppUrl;
    use \App\Http\Controllers\Concerns\InstallController\DetectInstallContext;
    use \App\Http\Controllers\Concerns\InstallController\DatabaseConnectionErrorMessage;
    use \App\Http\Controllers\Concerns\InstallController\DatabaseExists;
    use \App\Http\Controllers\Concerns\InstallController\DetectMariaDbCapabilities;
    use \App\Http\Controllers\Concerns\InstallController\TenantHasDemoData;
    private const INSTALLER_PLACEHOLDER_APP_KEY = 'base64:MDEyMzQ1Njc4OWFiY2RlZjAxMjM0NTY3ODlhYmNkZWY=';
}
