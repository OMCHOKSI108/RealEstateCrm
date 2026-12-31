<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait RunOperation
{
    /**
     * Seed demo data for a specific tenant.
     *
     * Usage:
     *   $this->callWith(DemoDataSeeder::class, ['tenantId' => $tenant->id]);
     *
     * Data is spread across ~6 months with a realistic ramp-up.
     */
    public function run(int $tenantId): void
    {
        [$faker, $tenant, $tenantId, $isRealEstate, $listingAgentRole, $buyersAgentRole, $agentRole, $acquisitionAgentRole, $dispositionAgentRole, $fieldScoutRole] = $this->initialize($tenantId ?? null);
        [$isRealEstate, $agent1, $tenantId, $agent2, $agent3] = $this->seedTeam($tenantId ?? null, $isRealEstate ?? null, $listingAgentRole ?? null, $buyersAgentRole ?? null, $agentRole ?? null, $acquisitionAgentRole ?? null, $dispositionAgentRole ?? null, $fieldScoutRole ?? null);
        [$agentIds, $allLeads, $i, $faker, $tenantId, $isRealEstate, $lead, $property] = $this->seedLeadCohorts($tenantId ?? null, $faker ?? null, $isRealEstate ?? null, $agent1 ?? null, $agent2 ?? null, $agent3 ?? null);
        [$tenant, $allLeads, $i, $lead, $faker, $tenantId, $isRealEstate] = $this->seedDeals($tenantId ?? null, $faker ?? null, $tenant ?? null, $isRealEstate ?? null, $allLeads ?? null, $i ?? null, $lead ?? null);
        [$faker, $buyer, $tenantId] = $this->seedBuyers($tenantId ?? null, $faker ?? null, $i ?? null);
        [$isRealEstate, $allLeads, $tenantId, $lead] = $this->seedLists($tenantId ?? null, $isRealEstate ?? null, $allLeads ?? null, $lead ?? null);
        [$tenantId, $isRealEstate, $lead, $faker] = $this->seedSequences($tenantId ?? null, $faker ?? null, $isRealEstate ?? null, $lead ?? null);
        [$tenantId, $deal, $faker] = $this->seedMatches($tenantId ?? null, $faker ?? null, $tenant ?? null, $buyer ?? null);
        [$tenantId] = $this->seedRealEstate($tenantId ?? null, $faker ?? null, $isRealEstate ?? null, $agentIds ?? null, $allLeads ?? null, $lead ?? null, $property ?? null, $deal ?? null);
        $this->seedPlugin($tenantId ?? null);
    }
}
