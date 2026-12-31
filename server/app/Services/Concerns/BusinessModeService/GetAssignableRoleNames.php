<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetAssignableRoleNames
{
    /**
     * Role names that may own leads, deals, tasks and activities.
     *
     * Unlike getAgentRoleNames() this deliberately includes 'admin'. On a fresh
     * install the admin is the only user in the tenant, so excluding them left
     * the "Assigned Agent" dropdown with zero options and made it impossible to
     * create the first lead.
     */
    public static function getAssignableRoleNames(?\App\Models\Tenant $tenant = null): array
    {
        return self::getRoles($tenant);
    }
}
