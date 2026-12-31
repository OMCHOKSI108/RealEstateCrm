<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
class BuyerPortalSettingsController extends Controller
{
    /**
     * Update portal settings for the tenant.
     */
    public function update(Request $request)
    {
        $validated = $request->validate(['buyer_portal_enabled' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_BOOLEAN_b2af22e6'], 'buyer_portal_headline' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'buyer_portal_description' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_2000_9168dca6']]);
        $tenant = auth()->user()->tenant;
        $tenant->update(['buyer_portal_enabled' => $request->boolean('buyer_portal_enabled'), 'buyer_portal_headline' => $validated['buyer_portal_headline'] ?? null, 'buyer_portal_description' => $validated['buyer_portal_description'] ?? null]);
        AuditLog::log('settings.buyer_portal.updated', $tenant);
        $label = \App\Services\BusinessModeService::isRealEstate() ? __('Client portal') : __('Buyer portal');
        return redirect()->route('settings.index', ['tab' => 'buyer-portal'])->with('success', $label . ' ' . __('settings updated.'));
    }
}
