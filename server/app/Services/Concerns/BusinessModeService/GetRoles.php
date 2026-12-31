<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetRoles
{
    // ─── Roles ───────────────────────────────────────────────
    public static function getRoles(?\App\Models\Tenant $tenant = null): array
    {
        return self::isRealEstate($tenant) ? self::REALESTATE_ROLES : self::WHOLESALE_ROLES;
    }
}
