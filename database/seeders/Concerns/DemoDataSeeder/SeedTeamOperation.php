<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedTeamOperation
{
    private function seedTeam($tenantId, $isRealEstate, $listingAgentRole, $buyersAgentRole, $agentRole, $acquisitionAgentRole, $dispositionAgentRole, $fieldScoutRole)
    {
        // Create demo team members for this tenant
        if ($isRealEstate) {
            $agent1 = \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $listingAgentRole->id, 'name' => 'Lauren Mitchell', \App\Support\Constants::ENUM_EMAIL => 'lauren.mitchell@demo.com', 'password' => bcrypt('password')]);
            $agent2 = \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $listingAgentRole->id, 'name' => 'Kevin Patel', \App\Support\Constants::ENUM_EMAIL => 'kevin.patel@demo.com', 'password' => bcrypt('password')]);
            $agent3 = \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $buyersAgentRole->id, 'name' => 'Maria Santos', \App\Support\Constants::ENUM_EMAIL => 'maria.santos@demo.com', 'password' => bcrypt('password')]);
            \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $agentRole->id, 'name' => 'James Cooper', \App\Support\Constants::ENUM_EMAIL => 'james.cooper@demo.com', 'password' => bcrypt('password')]);
        } else {
            $agent1 = \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $acquisitionAgentRole->id, 'name' => 'Sarah Williams', \App\Support\Constants::ENUM_EMAIL => 'sarah.williams@demo.com', 'password' => bcrypt('password')]);
            $agent2 = \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $acquisitionAgentRole->id, 'name' => 'David Chen', \App\Support\Constants::ENUM_EMAIL => 'david.chen@demo.com', 'password' => bcrypt('password')]);
            $agent3 = \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $acquisitionAgentRole->id, 'name' => 'Jessica Martinez', \App\Support\Constants::ENUM_EMAIL => 'jessica.martinez@demo.com', 'password' => bcrypt('password')]);
            \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $dispositionAgentRole->id, 'name' => 'Robert Taylor', \App\Support\Constants::ENUM_EMAIL => 'robert.taylor@demo.com', 'password' => bcrypt('password')]);
            \App\Models\User::withoutGlobalScopes()->create(['tenant_id' => $tenantId, 'role_id' => $fieldScoutRole->id, 'name' => 'Emily Nguyen', \App\Support\Constants::ENUM_EMAIL => 'emily.nguyen@demo.com', 'password' => bcrypt('password')]);
        }
        return [$isRealEstate ?? null, $agent1 ?? null, $tenantId ?? null, $agent2 ?? null, $agent3 ?? null];
    }
}
