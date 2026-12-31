<?php

namespace App\Services;

use App\Models\Tenant;
class BusinessModeService extends \App\Core\BaseService
{
    use \App\Services\Concerns\BusinessModeService\SetModeOverride;
    use \App\Services\Concerns\BusinessModeService\ResolveTenant;
    use \App\Services\Concerns\BusinessModeService\Mode;
    use \App\Services\Concerns\BusinessModeService\IsWholesale;
    use \App\Services\Concerns\BusinessModeService\IsRealEstate;
    use \App\Services\Concerns\BusinessModeService\GetStages;
    use \App\Services\Concerns\BusinessModeService\GetDefaultStage;
    use \App\Services\Concerns\BusinessModeService\GetStageLabel;
    use \App\Services\Concerns\BusinessModeService\GetStageLabels;
    use \App\Services\Concerns\BusinessModeService\GetBuyerMatchTriggerStage;
    use \App\Services\Concerns\BusinessModeService\GetTerminology;
    use \App\Services\Concerns\BusinessModeService\GetCustomFieldDefaults;
    use \App\Services\Concerns\BusinessModeService\GetDealFields;
    use \App\Services\Concerns\BusinessModeService\GetPropertyFields;
    use \App\Services\Concerns\BusinessModeService\GetRoles;
    use \App\Services\Concerns\BusinessModeService\GetAgentRoleNames;
    use \App\Services\Concerns\BusinessModeService\GetAssignableRoleNames;
    use \App\Services\Concerns\BusinessModeService\GetStagesForMode;
    use \App\Services\Concerns\BusinessModeService\GetLeadStatusesForMode;
    use \App\Services\Concerns\BusinessModeService\OppositeMode;
    use \App\Services\Concerns\BusinessModeService\GetRoleLabels;
    use \App\Services\Concerns\BusinessModeService\GetDashboardKpiConfig;
    use \App\Services\Concerns\BusinessModeService\GetAiSystemContext;
    use \App\Services\Concerns\BusinessModeService\GetScoreWeights;
    use \App\Services\Concerns\BusinessModeService\GetFieldTypes;
    use \App\Services\Concerns\BusinessModeService\GetShowingOutcomes;
    use \App\Services\Concerns\BusinessModeService\GetFinancingTypes;
    use \App\Services\Concerns\BusinessModeService\GetDefaultChecklistItems;
    /**
     * Selectable business modes. The mode decides which modules, pipeline
     * stages, lead statuses and roles a tenant sees.
     */
    public const MODES = \App\Support\Constants::BUSINESS_MODE_SERVICE_MODES;
    // ── Wholesale pipeline stages (current default) ──
    public const WHOLESALE_STAGES = \App\Support\Constants::BUSINESS_MODE_SERVICE_WHOLESALE_STAGES;
    // ── Real estate agent pipeline stages ──
    public const REALESTATE_STAGES = \App\Support\Constants::BUSINESS_MODE_SERVICE_REALESTATE_STAGES;
    // ── Wholesale lead statuses ──
    public const WHOLESALE_LEAD_STATUSES = \App\Support\Constants::BUSINESS_MODE_SERVICE_WHOLESALE_LEAD_STATUSES;
    // ── Real estate lead statuses ──
    public const REALESTATE_LEAD_STATUSES = \App\Support\Constants::BUSINESS_MODE_SERVICE_REALESTATE_LEAD_STATUSES;
    // ── Wholesale distress markers ──
    public const WHOLESALE_DISTRESS_MARKERS = \App\Support\Constants::BUSINESS_MODE_SERVICE_WHOLESALE_DISTRESS_MARKERS;
    // ── Wholesale lead sources ──
    public const WHOLESALE_LEAD_SOURCES = \App\Support\Constants::BUSINESS_MODE_SERVICE_WHOLESALE_LEAD_SOURCES;
    // ── Real estate lead sources ──
    public const REALESTATE_LEAD_SOURCES = \App\Support\Constants::BUSINESS_MODE_SERVICE_REALESTATE_LEAD_SOURCES;
    // ── Wholesale roles ──
    public const WHOLESALE_ROLES = \App\Support\Constants::BUSINESS_MODE_SERVICE_WHOLESALE_ROLES;
    // ── Real estate roles ──
    public const REALESTATE_ROLES = \App\Support\Constants::BUSINESS_MODE_SERVICE_REALESTATE_ROLES;
    /**
     * Override the mode for CLI/testing contexts where no auth tenant exists.
     * Call with null to clear the override.
     */
    protected static ?string $modeOverride = null;
}
