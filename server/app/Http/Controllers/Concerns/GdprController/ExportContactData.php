<?php

namespace App\Http\Controllers\Concerns\GdprController;

trait ExportContactData
{
    /**
     * Export all data for a specific lead/contact as a JSON download.
     * Admin-only action for GDPR data subject access requests on contacts.
     */
    public function exportContactData(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $tenantId = auth()->user()->tenant_id;
        $lead = \App\Models\Lead::withoutGlobalScopes()->where('id', $request->lead_id)->where('tenant_id', $tenantId)->first();
        if (!$lead) {
            return back()->with('error', __('Lead not found within your tenant.'));
        }
        // Lead profile data
        $leadData = $lead->toArray();
        // Property data
        $property = \Illuminate\Support\Facades\DB::table(\App\Support\Constants::ENUM_PROPERTIES)->where('tenant_id', $tenantId)->where('lead_id', $lead->id)->first();
        // Activities for this lead
        $activities = \App\Models\Activity::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('lead_id', $lead->id)->get()->toArray();
        // Tasks for this lead
        $tasks = \App\Models\Task::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('lead_id', $lead->id)->get()->toArray();
        // Notes are stored in the lead's notes field, but also check activities with type 'note'
        $notes = \App\Models\Activity::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('lead_id', $lead->id)->where(\App\Support\Constants::ENUM_TYPE, \App\Support\Constants::ENUM_NOTE)->get()->toArray();
        // Audit log entries referencing this lead
        $auditLogs = \Illuminate\Support\Facades\DB::table('audit_log')->where('tenant_id', $tenantId)->where('model_type', \App\Models\Lead::class)->where('model_id', $lead->id)->get()->toArray();
        $export = ['export_date' => now()->toIso8601String(), 'tenant_id' => $tenantId, \App\Support\Constants::ENUM_LEAD => $leadData, \App\Support\Constants::ENUM_PROPERTY => $property, 'activities' => $activities, 'tasks' => $tasks, \App\Support\Constants::ENUM_NOTES => $notes, 'audit_log' => $auditLogs];
        \App\Models\AuditLog::log('gdpr.contact_data_exported', $lead, null, ['exported_lead_id' => $lead->id]);
        $filename = 'gdpr-contact-export-' . $lead->id . '-' . now()->format('Y-m-d') . '.json';
        return response()->streamDownload(function () use ($export) {
            echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, ['Content-Type' => 'application/json']);
    }
}
