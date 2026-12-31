<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
class DashboardWidgetService extends \App\Core\BaseService
{
    public const WIDGETS = \App\Support\Constants::DASHBOARD_WIDGET_SERVICE_WIDGETS;
    public static function getEligibleWidgets(User $user): array
    {
        $roleName = $user->role->name ?? \App\Support\Constants::ENUM_AGENT;
        $eligible = [];
        foreach (self::WIDGETS as $key => $widget) {
            if (in_array($roleName, $widget[\App\Support\Constants::ENUM_ROLES])) {
                $eligible[$key] = $widget[\App\Support\Constants::ENUM_LABEL];
            }
        }
        return $eligible;
    }
    public static function getActiveWidgets(User $user): array
    {
        // Priority: user override → tenant role default → all eligible
        if ($user->dashboard_widgets !== null) {
            return $user->dashboard_widgets;
        }
        $tenant = $user->tenant;
        $roleName = $user->role->name ?? \App\Support\Constants::ENUM_AGENT;
        if ($tenant && $tenant->default_dashboard_widgets !== null) {
            $defaults = $tenant->default_dashboard_widgets;
            if (isset($defaults[$roleName])) {
                return $defaults[$roleName];
            }
        }
        // Default: all eligible widgets enabled
        return array_keys(self::getEligibleWidgets($user));
    }
    public static function isWidgetActive(User $user, string $widget): bool
    {
        return in_array($widget, self::getActiveWidgets($user));
    }
}
