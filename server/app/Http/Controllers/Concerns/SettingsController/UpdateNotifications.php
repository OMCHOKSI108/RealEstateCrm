<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateNotifications
{
    /**
     * Update notification preferences for the tenant.
     */
    public function updateNotifications(\Illuminate\Http\Request $request)
    {
        $tenant = auth()->user()->tenant;
        $notificationTypes = [\App\Support\Constants::ENUM_LEAD_ASSIGNED, \App\Support\Constants::ENUM_DEAL_STAGE_CHANGED, \App\Support\Constants::ENUM_DUE_DILIGENCE_WARNING, 'buyer_matched', \App\Support\Constants::ENUM_TEAM_MEMBER_INVITED, 'sequence_email'];
        $preferences = [];
        foreach ($notificationTypes as $type) {
            $preferences[$type] = $request->boolean($type);
        }
        $tenant->update(['notification_preferences' => $preferences]);
        \App\Models\AuditLog::log('settings.notifications_updated', $tenant);
        return redirect()->route('settings.index', ['tab' => 'notifications'])->with('success', 'Notification preferences updated.');
    }
}
