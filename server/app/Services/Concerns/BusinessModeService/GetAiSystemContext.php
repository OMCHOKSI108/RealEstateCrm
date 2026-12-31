<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetAiSystemContext
{
    // ─── AI Context ──────────────────────────────────────────
    public static function getAiSystemContext(?\App\Models\Tenant $tenant = null): string
    {
        if (self::isRealEstate($tenant)) {
            return 'You are an AI assistant for a real estate agent CRM. The user is a real estate agent or broker who represents sellers listing properties and buyers purchasing homes. Focus on listings, showings, offers, commissions, and the traditional real estate sales cycle.';
        }
        return 'You are an AI assistant for a real estate wholesaling CRM. The user is a real estate wholesaler who acquires properties under contract from motivated sellers and assigns or sells those contracts to cash buyers. Focus on deal analysis, ARV, assignment fees, motivated seller signals, and disposition strategies.';
    }
}
