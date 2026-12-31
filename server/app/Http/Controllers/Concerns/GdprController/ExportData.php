<?php

namespace App\Http\Controllers\Concerns\GdprController;

trait ExportData
{
    /**
     * Export all data associated with a user as a JSON download.
     * Admin-only action for GDPR data subject access requests.
     */
    public function exportData(\Illuminate\Http\Request $request)
    {
        $request->validate(['user_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_EXISTS_USERS_ID_f50d5b85']]);
        $tenantId = auth()->user()->tenant_id;
        $user = \App\Models\User::withoutGlobalScopes()->where('id', $request->user_id)->where('tenant_id', $tenantId)->first();
        if (!$user) {
            return back()->with('error', __('User not found within your tenant.'));
        }
        // Gather user profile
        $profile = ['id' => $user->id, 'name' => $user->name, \App\Support\Constants::ENUM_EMAIL => $user->email, 'is_active' => $user->is_active, 'created_at' => $user->created_at?->toIso8601String(), 'updated_at' => $user->updated_at?->toIso8601String()];
        // Leads created by or assigned to this user
        $leads = \App\Models\Lead::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('agent_id', $user->id)->get()->toArray();
        // Activities logged by this user
        $activities = \App\Models\Activity::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('agent_id', $user->id)->get()->toArray();
        // Tasks created/assigned to this user
        $tasks = \App\Models\Task::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('agent_id', $user->id)->get()->toArray();
        // Audit log entries for this user
        $auditLogs = \Illuminate\Support\Facades\DB::table('audit_log')->where('tenant_id', $tenantId)->where('user_id', $user->id)->get()->toArray();
        $export = ['export_date' => now()->toIso8601String(), 'tenant_id' => $tenantId, 'user_profile' => $profile, \App\Support\Constants::ENUM_LEADS => $leads, 'activities' => $activities, 'tasks' => $tasks, 'audit_log' => $auditLogs];
        \App\Models\AuditLog::log('gdpr.user_data_exported', $user, null, ['exported_user_id' => $user->id]);
        $filename = 'gdpr-export-' . $user->id . '-' . now()->format('Y-m-d') . '.json';
        return response()->streamDownload(function () use ($export) {
            echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, ['Content-Type' => 'application/json']);
    }
}
