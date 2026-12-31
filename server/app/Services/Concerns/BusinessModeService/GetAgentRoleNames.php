<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetAgentRoleNames
{
    /**
     * Agent role names (excludes admin) for the current business mode.
     * Useful for building agent dropdowns, report filters, and team queries.
     */
    public static function getAgentRoleNames(?\App\Models\Tenant $tenant = null): array
    {
        return array_values(array_filter(self::getRoles($tenant), fn($r) => $r !== \App\Support\Constants::ENUM_ADMIN));
    }
}
