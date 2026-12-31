<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group');
            $table->string('display_name');
            $table->timestamps();
        });
        Schema::create('role_permission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->unique(['role_id', 'permission_id']);
        });
        // Add is_system flag and tenant_id to roles for custom roles
        Schema::table(\App\Support\Constants::ENUM_ROLES, function (Blueprint $table) {
            $table->boolean('is_system')->default(false)->after('display_name');
            $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
            $table->index('tenant_id');
        });
        // Mark existing roles as system roles
        DB::table(\App\Support\Constants::ENUM_ROLES)->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_ACQUISITION_AGENT, \App\Support\Constants::ENUM_DISPOSITION_AGENT, \App\Support\Constants::ENUM_FIELD_SCOUT])->update(['is_system' => true]);
        // Seed default permissions
        $permissions = [['key' => 'leads.view', 'group' => \App\Support\Constants::ENUM_LEADS, 'display_name' => 'View Leads'], ['key' => 'leads.create', 'group' => \App\Support\Constants::ENUM_LEADS, 'display_name' => 'Create Leads'], ['key' => 'leads.edit', 'group' => \App\Support\Constants::ENUM_LEADS, 'display_name' => 'Edit Leads'], ['key' => 'leads.delete', 'group' => \App\Support\Constants::ENUM_LEADS, 'display_name' => 'Delete Leads'], ['key' => 'leads.export', 'group' => \App\Support\Constants::ENUM_LEADS, 'display_name' => 'Export Leads'], ['key' => 'leads.bulk_actions', 'group' => \App\Support\Constants::ENUM_LEADS, 'display_name' => 'Bulk Actions on Leads'], ['key' => 'properties.view', 'group' => \App\Support\Constants::ENUM_PROPERTIES, 'display_name' => 'View Properties'], ['key' => 'properties.create', 'group' => \App\Support\Constants::ENUM_PROPERTIES, 'display_name' => 'Create Properties'], ['key' => 'properties.edit', 'group' => \App\Support\Constants::ENUM_PROPERTIES, 'display_name' => 'Edit Properties'], ['key' => 'deals.view', 'group' => \App\Support\Constants::ENUM_DEALS, 'display_name' => 'View Pipeline'], ['key' => 'deals.create', 'group' => \App\Support\Constants::ENUM_DEALS, 'display_name' => 'Create Deals'], ['key' => 'deals.edit', 'group' => \App\Support\Constants::ENUM_DEALS, 'display_name' => 'Edit Deals'], ['key' => 'deals.export', 'group' => \App\Support\Constants::ENUM_DEALS, 'display_name' => 'Export Deals'], ['key' => 'buyers.view', 'group' => \App\Support\Constants::ENUM_BUYERS, 'display_name' => 'View Buyers'], ['key' => 'buyers.create', 'group' => \App\Support\Constants::ENUM_BUYERS, 'display_name' => 'Create Buyers'], ['key' => 'buyers.edit', 'group' => \App\Support\Constants::ENUM_BUYERS, 'display_name' => 'Edit Buyers'], ['key' => 'buyers.delete', 'group' => \App\Support\Constants::ENUM_BUYERS, 'display_name' => 'Delete Buyers'], ['key' => 'buyers.export', 'group' => \App\Support\Constants::ENUM_BUYERS, 'display_name' => 'Export Buyers'], ['key' => 'calendar.view', 'group' => 'calendar', 'display_name' => 'View Calendar'], ['key' => 'reports.view', 'group' => 'reports', 'display_name' => 'View Reports'], ['key' => 'reports.export', 'group' => 'reports', 'display_name' => 'Export Reports'], ['key' => 'sequences.view', 'group' => 'sequences', 'display_name' => 'View Sequences'], ['key' => 'sequences.manage', 'group' => 'sequences', 'display_name' => 'Manage Sequences'], ['key' => 'lists.view', 'group' => 'lists', 'display_name' => 'View Lists'], ['key' => 'lists.manage', 'group' => 'lists', 'display_name' => 'Manage Lists'], ['key' => 'tags.manage', 'group' => 'tags', 'display_name' => 'Manage Tags'], ['key' => 'settings.manage', 'group' => 'settings', 'display_name' => 'Manage Settings'], ['key' => 'settings.team', 'group' => 'settings', 'display_name' => 'Manage Team Members'], ['key' => 'settings.roles', 'group' => 'settings', 'display_name' => 'Manage Roles & Permissions'], ['key' => 'audit_log.view', 'group' => 'settings', 'display_name' => 'View Audit Log'], ['key' => 'plugins.manage', 'group' => 'settings', 'display_name' => 'Manage Plugins'], ['key' => 'api.manage', 'group' => 'settings', 'display_name' => 'Manage API Settings'], ['key' => 'profile.edit', 'group' => 'profile', 'display_name' => 'Edit Own Profile']];
        $now = now();
        foreach ($permissions as &$p) {
            $p['created_at'] = $now;
            $p['updated_at'] = $now;
        }
        DB::table('permissions')->insert($permissions);
        // Map default permissions to existing system roles
        $allPermIds = DB::table('permissions')->pluck('id', 'key');
        $rolePerms = [
            \App\Support\Constants::ENUM_ADMIN => $allPermIds->keys()->toArray(),
            // Admin gets everything
            \App\Support\Constants::ENUM_AGENT => ['leads.view', 'leads.create', 'leads.edit', 'leads.delete', 'leads.export', 'leads.bulk_actions', 'properties.view', 'properties.create', 'properties.edit', 'deals.view', 'deals.create', 'deals.edit', 'deals.export', 'calendar.view', 'profile.edit'],
            \App\Support\Constants::ENUM_ACQUISITION_AGENT => ['leads.view', 'leads.create', 'leads.edit', 'leads.delete', 'leads.export', 'leads.bulk_actions', 'properties.view', 'properties.create', 'properties.edit', 'deals.view', 'deals.create', 'deals.edit', 'deals.export', 'calendar.view', 'profile.edit'],
            \App\Support\Constants::ENUM_DISPOSITION_AGENT => ['deals.view', 'deals.create', 'deals.edit', 'deals.export', 'buyers.view', 'buyers.create', 'buyers.edit', 'buyers.delete', 'buyers.export', 'calendar.view', 'profile.edit'],
            \App\Support\Constants::ENUM_FIELD_SCOUT => ['properties.view', 'properties.create', 'profile.edit'],
        ];
        $inserts = [];
        foreach ($rolePerms as $roleName => $permKeys) {
            $roleId = DB::table(\App\Support\Constants::ENUM_ROLES)->where('name', $roleName)->value('id');
            if (!$roleId) {
                continue;
            }
            foreach ($permKeys as $key) {
                if (isset($allPermIds[$key])) {
                    $inserts[] = ['role_id' => $roleId, 'permission_id' => $allPermIds[$key]];
                }
            }
        }
        DB::table('role_permission')->insert($inserts);
    }
    public function down(): void
    {
        Schema::table(\App\Support\Constants::ENUM_ROLES, function (Blueprint $table) {
            $table->dropIndex(['tenant_id']);
            $table->dropColumn(['is_system', 'tenant_id']);
        });
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
    }
};
