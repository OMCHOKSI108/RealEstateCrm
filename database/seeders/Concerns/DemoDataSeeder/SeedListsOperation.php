<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedListsOperation
{
    private function seedLists($tenantId, $isRealEstate, $allLeads, $lead)
    {
        // ── Create lists and link leads (wholesale: distress lists, real estate: source lists) ──
        if ($isRealEstate) {
            $listTypes = [['name' => 'Open House Attendees', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_OPEN_HOUSE, 'imported' => now()->subMonths(5)->toDateString()], ['name' => 'Website Inquiries', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_WEBSITE, 'imported' => now()->subMonths(4)->toDateString()], ['name' => 'Past Client Referrals', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_REFERRAL, 'imported' => now()->subMonths(3)->toDateString()], ['name' => 'Zillow Leads', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_ZILLOW, 'imported' => now()->subMonths(2)->toDateString()], ['name' => 'Sphere of Influence', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_SPHERE, 'imported' => now()->subMonth()->toDateString()]];
        } else {
            $listTypes = [['name' => 'Tax Delinquent List', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_TAX_DELINQUENT, 'imported' => now()->subMonths(5)->toDateString()], ['name' => 'Probate List', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_PROBATE, 'imported' => now()->subMonths(4)->toDateString()], ['name' => 'Code Violation List', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_CODE_VIOLATION, 'imported' => now()->subMonths(3)->toDateString()], ['name' => 'Pre-Foreclosure List', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_PRE_FORECLOSURE, 'imported' => now()->subMonths(2)->toDateString()], ['name' => 'Absentee Owner List', \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_ABSENTEE_OWNER, 'imported' => now()->subMonth()->toDateString()]];
        }
        $chunkSize = (int) floor(count($allLeads) / count($listTypes));
        foreach ($listTypes as $index => $listType) {
            $list = \App\Models\LeadList::create(['tenant_id' => $tenantId, 'name' => $listType['name'], \App\Support\Constants::ENUM_TYPE => $listType[\App\Support\Constants::ENUM_TYPE], 'record_count' => 0, 'imported_at' => \Carbon\Carbon::parse($listType['imported'])]);
            $start = $index * $chunkSize;
            $listLeads = array_slice($allLeads, $start, $chunkSize);
            $leadIds = array_map(fn($lead) => $lead->id, $listLeads);
            $list->leads()->attach(array_fill_keys($leadIds, ['tenant_id' => $tenantId]));
            $list->update(['record_count' => count($leadIds)]);
        }
        return [$isRealEstate ?? null, $allLeads ?? null, $tenantId ?? null, $lead ?? null];
    }
}
