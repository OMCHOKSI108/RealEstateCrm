<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
class DemoWorkspaceSeeder extends Seeder
{
    /**
     * Seed the application's database with demo data.
     *
     * Creates roles, a demo tenant + admin, then delegates to
     * DemoDataSeeder for the actual demo content.
     */
    public function run(): void
    {
        // Seed essential data (roles)
        $this->call(BaseSeeder::class);
        $adminRole = Role::where('name', \App\Support\Constants::ENUM_ADMIN)->first();
        // ── Wholesale demo tenant ──────────────────────────
        $wholesaleTenant = Tenant::create(['name' => 'Apex Wholesale Properties', 'slug' => 'apex-wholesale', \App\Support\Constants::ENUM_EMAIL => 'admin@demo.com', 'business_mode' => \App\Support\Constants::ENUM_WHOLESALE, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_ACTIVE]);
        User::withoutGlobalScopes()->create(['tenant_id' => $wholesaleTenant->id, 'role_id' => $adminRole->id, 'name' => 'Marcus Johnson', 'onboarding_completed' => false, \App\Support\Constants::ENUM_EMAIL => 'admin@demo.com', 'password' => bcrypt('password')]);
        $this->callWith(DemoDataSeeder::class, ['tenantId' => $wholesaleTenant->id]);
        // ── Real Estate Agent demo tenant ──────────────────
        $realestateTenant = Tenant::create(['name' => 'Pinnacle Realty Group', 'slug' => 'pinnacle-realty', \App\Support\Constants::ENUM_EMAIL => 'agent@demo.com', 'business_mode' => \App\Support\Constants::ENUM_REALESTATE, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_ACTIVE]);
        User::withoutGlobalScopes()->create(['tenant_id' => $realestateTenant->id, 'role_id' => $adminRole->id, 'name' => 'Amanda Brooks', 'onboarding_completed' => false, \App\Support\Constants::ENUM_EMAIL => 'agent@demo.com', 'password' => bcrypt('password')]);
        $this->callWith(DemoDataSeeder::class, ['tenantId' => $realestateTenant->id]);
    }
}
