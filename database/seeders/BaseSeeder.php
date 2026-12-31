<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
class BaseSeeder extends Seeder
{
    /**
     * Seed essential data required for the app to function.
     */
    public function run(): void
    {
        $roles = [\App\Support\Constants::ENUM_ADMIN => 'Admin', \App\Support\Constants::ENUM_ACQUISITION_AGENT => 'Acquisition Agent', \App\Support\Constants::ENUM_DISPOSITION_AGENT => 'Disposition Agent', \App\Support\Constants::ENUM_FIELD_SCOUT => 'Field Scout', \App\Support\Constants::ENUM_AGENT => 'Agent', \App\Support\Constants::ENUM_LISTING_AGENT => 'Listing Agent', \App\Support\Constants::ENUM_BUYERS_AGENT => 'Buyers Agent'];
        foreach ($roles as $name => $displayName) {
            Role::firstOrCreate(['name' => $name], ['display_name' => $displayName, 'is_system' => true]);
        }
        if (!Schema::hasTable('permissions') || !Schema::hasTable('role_permission')) {
            return;
        }
        $allPermissions = Permission::query()->pluck('id', 'key');
        if ($allPermissions->isEmpty()) {
            return;
        }
        $rolePermissions = [\App\Support\Constants::ENUM_ADMIN => $allPermissions->keys()->all(), \App\Support\Constants::ENUM_AGENT => ['leads.view', 'leads.create', 'leads.edit', 'leads.delete', 'leads.export', 'leads.bulk_actions', 'properties.view', 'properties.create', 'properties.edit', 'deals.view', 'deals.create', 'deals.edit', 'deals.export', 'calendar.view', 'profile.edit'], \App\Support\Constants::ENUM_ACQUISITION_AGENT => ['leads.view', 'leads.create', 'leads.edit', 'leads.delete', 'leads.export', 'leads.bulk_actions', 'properties.view', 'properties.create', 'properties.edit', 'deals.view', 'deals.create', 'deals.edit', 'deals.export', 'calendar.view', 'profile.edit'], \App\Support\Constants::ENUM_DISPOSITION_AGENT => ['deals.view', 'deals.create', 'deals.edit', 'deals.export', 'buyers.view', 'buyers.create', 'buyers.edit', 'buyers.delete', 'buyers.export', 'calendar.view', 'profile.edit'], \App\Support\Constants::ENUM_FIELD_SCOUT => ['properties.view', 'properties.create', 'profile.edit'], \App\Support\Constants::ENUM_LISTING_AGENT => ['leads.view', 'leads.create', 'leads.edit', 'leads.export', 'properties.view', 'properties.create', 'properties.edit', 'deals.view', 'deals.create', 'deals.edit', 'deals.export', 'calendar.view', 'profile.edit'], \App\Support\Constants::ENUM_BUYERS_AGENT => ['leads.view', 'leads.create', 'leads.edit', 'leads.export', 'deals.view', 'deals.create', 'deals.edit', 'deals.export', 'buyers.view', 'buyers.create', 'buyers.edit', 'buyers.export', 'properties.view', 'calendar.view', 'profile.edit']];
        foreach ($rolePermissions as $roleName => $permissionKeys) {
            $role = Role::where('name', $roleName)->first();
            if (!$role) {
                continue;
            }
            $permissionIds = collect($permissionKeys)->map(fn(string $key) => $allPermissions[$key] ?? null)->filter()->values()->all();
            $role->permissions()->sync($permissionIds);
        }
    }
}
