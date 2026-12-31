<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait UpdateBusinessMode
{
    /**
     * Switch the tenant between wholesale and real estate mode.
     *
     * This deliberately does NOT migrate existing data. Stages and statuses are
     * stored as raw strings, and the two modes use different vocabularies, so
     * remapping is a judgement call only the operator can make. The settings
     * screen shows exactly how many records would be stranded and requires a
     * typed confirmation before this endpoint will act.
     */
    public function updateBusinessMode(\Illuminate\Http\Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        $tenant = auth()->user()->tenant;
        $validated = $request->validate(['business_mode' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], \Illuminate\Validation\Rule::in(array_keys(\App\Services\BusinessModeService::MODES))], 'confirmation' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'string']]);
        if (strtoupper(trim($validated['confirmation'])) !== 'SWITCH') {
            return redirect()->route('settings.index', ['tab' => 'general'])->with('error', __('Type SWITCH to confirm the business mode change.'));
        }
        $from = $tenant->business_mode ?? \App\Support\Constants::ENUM_WHOLESALE;
        $to = $validated['business_mode'];
        if ($from === $to) {
            return redirect()->route('settings.index', ['tab' => 'general'])->with('error', __('That is already the current business mode.'));
        }
        $impact = $this->businessModeImpact($tenant);
        $tenant->update(['business_mode' => $to]);
        \App\Models\AuditLog::log('tenant.business_mode_changed', $tenant, ['business_mode' => $from], ['business_mode' => $to, 'stranded_deals' => $impact[\App\Support\Constants::ENUM_DEALS], 'stranded_leads' => $impact[\App\Support\Constants::ENUM_LEADS]]);
        return redirect()->route('settings.index', ['tab' => 'general'])->with('success', __('Business mode switched to :mode. Review any deals and leads still holding stages or statuses from the previous mode.', ['mode' => __(\App\Services\BusinessModeService::MODES[$to])]));
    }
}
