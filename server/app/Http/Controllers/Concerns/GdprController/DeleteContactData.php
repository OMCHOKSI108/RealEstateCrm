<?php

namespace App\Http\Controllers\Concerns\GdprController;

trait DeleteContactData
{
    /**
     * Anonymize a lead/contact record, removing PII but keeping the record for stats.
     * Admin-only action for GDPR right-to-erasure on contacts.
     */
    public function deleteContactData(\Illuminate\Http\Request $request)
    {
        $request->validate(['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'confirm' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ACCEPTED_5892fa52']]);
        $tenantId = auth()->user()->tenant_id;
        $lead = \App\Models\Lead::withoutGlobalScopes()->where('id', $request->lead_id)->where('tenant_id', $tenantId)->first();
        if (!$lead) {
            return back()->with('error', __('Lead not found within your tenant.'));
        }
        $oldValues = ['first_name' => $lead->first_name, 'last_name' => $lead->last_name, 'phone' => $lead->phone, \App\Support\Constants::ENUM_EMAIL => $lead->email];
        // Anonymize PII fields on the lead
        $lead->update(['first_name' => 'Anonymized', 'last_name' => 'Contact #' . $lead->id, 'phone' => null, \App\Support\Constants::ENUM_EMAIL => null, \App\Support\Constants::ENUM_NOTES => null]);
        // Anonymize property address if present
        \Illuminate\Support\Facades\DB::table(\App\Support\Constants::ENUM_PROPERTIES)->where('tenant_id', $tenantId)->where('lead_id', $lead->id)->update(['address' => 'Anonymized', 'city' => 'Anonymized', 'state' => '', 'zip_code' => '', \App\Support\Constants::ENUM_NOTES => null, 'updated_at' => now()]);
        \App\Models\AuditLog::log('gdpr.contact_data_deleted', $lead, $oldValues, ['anonymized_lead_id' => $lead->id]);
        return back()->with('success', __('Contact data has been anonymized. The record is kept for statistical purposes.'));
    }
}
