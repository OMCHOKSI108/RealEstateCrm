<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait InitializeOperation
{
    private function initialize($tenantId)
    {
        $faker = \Faker\Factory::create();
        $tenant = \App\Models\Tenant::find($tenantId);
        if ($tenant) {
            $options = $tenant->custom_options ?? [];
            $options['demo_data_loaded'] = true;
            $tenant->update(['custom_options' => $options]);
        }
        $isRealEstate = $tenant && $tenant->business_mode === \App\Support\Constants::ENUM_REALESTATE;
        if ($isRealEstate) {
            // Seed real estate roles if they don't exist yet
            foreach ([\App\Support\Constants::ENUM_LISTING_AGENT => 'Listing Agent', \App\Support\Constants::ENUM_BUYERS_AGENT => 'Buyers Agent'] as $name => $display) {
                \App\Models\Role::firstOrCreate(['name' => $name], ['display_name' => $display, 'is_system' => true]);
            }
            $listingAgentRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_LISTING_AGENT)->first();
            $buyersAgentRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_BUYERS_AGENT)->first();
            $agentRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_AGENT)->first();
        } else {
            $acquisitionAgentRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_ACQUISITION_AGENT)->first();
            $dispositionAgentRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_DISPOSITION_AGENT)->first();
            $fieldScoutRole = \App\Models\Role::where('name', \App\Support\Constants::ENUM_FIELD_SCOUT)->first();
        }
        return [$faker ?? null, $tenant ?? null, $tenantId ?? null, $isRealEstate ?? null, $listingAgentRole ?? null, $buyersAgentRole ?? null, $agentRole ?? null, $acquisitionAgentRole ?? null, $dispositionAgentRole ?? null, $fieldScoutRole ?? null];
    }
}
