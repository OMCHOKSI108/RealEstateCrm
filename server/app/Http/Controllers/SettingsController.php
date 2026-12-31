<?php

namespace App\Http\Controllers;

use App\Http\Requests\DistributionSettingsRequest;
use App\Http\Requests\GeneralSettingsRequest;
use App\Models\AuditLog;
use App\Models\CustomFieldDefinition;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\LeadSourceCost;
use App\Models\Permission;
use App\Models\Plugin;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use App\Services\BusinessModeService;
use App\Services\CustomFieldService;
use App\Services\UpdateManagerService;
use App\Services\Settings\BackupService;
use App\Services\Settings\LanguageFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Notifications\TeamMemberInvited;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
class SettingsController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\SettingsController\Index;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateGeneral;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateStorage;
    use \App\Http\Controllers\Concerns\SettingsController\TestS3Connection;
    use \App\Http\Controllers\Concerns\SettingsController\TestSms;
    use \App\Http\Controllers\Concerns\SettingsController\BackupList;
    use \App\Http\Controllers\Concerns\SettingsController\BackupCreate;
    use \App\Http\Controllers\Concerns\SettingsController\BackupDownload;
    use \App\Http\Controllers\Concerns\SettingsController\BackupDelete;
    use \App\Http\Controllers\Concerns\SettingsController\ApiLogs;
    use \App\Http\Controllers\Concerns\SettingsController\InviteAgent;
    use \App\Http\Controllers\Concerns\SettingsController\ToggleAgent;
    use \App\Http\Controllers\Concerns\SettingsController\DestroyAgent;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateBusinessMode;
    use \App\Http\Controllers\Concerns\SettingsController\BusinessModeImpact;
    use \App\Http\Controllers\Concerns\SettingsController\Reset2fa;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateDistribution;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateLeadSourceCosts;
    use \App\Http\Controllers\Concerns\SettingsController\AddLeadSource;
    use \App\Http\Controllers\Concerns\SettingsController\RemoveLeadSource;
    use \App\Http\Controllers\Concerns\SettingsController\AddCustomOption;
    use \App\Http\Controllers\Concerns\SettingsController\RemoveCustomOption;
    use \App\Http\Controllers\Concerns\SettingsController\StoreCustomField;
    use \App\Http\Controllers\Concerns\SettingsController\DestroyCustomField;
    use \App\Http\Controllers\Concerns\SettingsController\GenerateApiKey;
    use \App\Http\Controllers\Concerns\SettingsController\ToggleApi;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateAiSettings;
    use \App\Http\Controllers\Concerns\SettingsController\ToggleAi;
    use \App\Http\Controllers\Concerns\SettingsController\ToggleAiBriefings;
    use \App\Http\Controllers\Concerns\SettingsController\Impersonate;
    use \App\Http\Controllers\Concerns\SettingsController\StopImpersonation;
    use \App\Http\Controllers\Concerns\SettingsController\Health;
    use \App\Http\Controllers\Concerns\SettingsController\GetLanguages;
    use \App\Http\Controllers\Concerns\SettingsController\GetLanguageFile;
    use \App\Http\Controllers\Concerns\SettingsController\SaveLanguageFile;
    use \App\Http\Controllers\Concerns\SettingsController\UploadLanguageFile;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateNotifications;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateMail;
    use \App\Http\Controllers\Concerns\SettingsController\TestEmail;
    use \App\Http\Controllers\Concerns\SettingsController\StoreWebhook;
    use \App\Http\Controllers\Concerns\SettingsController\ToggleWebhook;
    use \App\Http\Controllers\Concerns\SettingsController\DestroyWebhook;
    use \App\Http\Controllers\Concerns\SettingsController\DecryptMailPassword;
    use \App\Http\Controllers\Concerns\SettingsController\FactoryReset;
    use \App\Http\Controllers\Concerns\SettingsController\Roles;
    use \App\Http\Controllers\Concerns\SettingsController\CreateRole;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateRolePermissions;
    use \App\Http\Controllers\Concerns\SettingsController\DeleteRole;
    use \App\Http\Controllers\Concerns\SettingsController\UpdateDashboardDefaults;
    public function __construct(private readonly \App\Services\Settings\BackupService $backupService, private readonly \App\Services\Settings\LanguageFileService $languageFileService)
    {
    }
}
