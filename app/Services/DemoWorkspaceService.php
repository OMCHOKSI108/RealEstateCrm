<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DemoWorkspaceService
{
    /** Clear only the current, explicitly identified demo workspace. */
    public function clear(User $admin, bool $resetCompanyProfile = true): void
    {
        abort_unless($admin->isAdmin() && $admin->tenant->hasDemoWorkspaceData(), 403);

        DB::transaction(function () use ($admin, $resetCompanyProfile) {
            $tenantId = $admin->tenant_id;
            $tenant = Tenant::whereKey($tenantId)->lockForUpdate()->firstOrFail();
            abort_unless($tenant->hasDemoWorkspaceData(), 403);

            if (Schema::hasTable('taggables')) {
                foreach ([
                    \App\Models\Lead::class => 'leads',
                    \App\Models\Deal::class => 'deals',
                    \App\Models\Buyer::class => 'buyers',
                    \App\Models\Property::class => 'properties',
                ] as $model => $table) {
                    DB::table('taggables')->where('taggable_type', (new $model)->getMorphClass())
                        ->whereIn('taggable_id', DB::table($table)->select('id')->where('tenant_id', $tenantId))
                        ->delete();
                }
            }

            // Children without tenant_id (documents, matches, steps) have cascading FKs.
            // Never truncate tables, disable constraints, or clear another workspace.
            foreach ([
                'generated_documents', 'comparable_sales', 'buyer_transactions', 'open_house_attendees',
                'open_houses', 'showings', 'deal_offers', 'transaction_checklists',
                'sequence_enrollments', 'sequences', 'activities', 'tasks', 'lead_claims',
                'deals', 'lead_photos', 'properties', 'leads', 'buyers', 'imports_log',
                'lists', 'saved_views', 'saved_mappings',
            ] as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->where('tenant_id', $tenantId)->delete();
                }
            }

            $tenantUserIds = User::where('tenant_id', $tenantId)->pluck('id');
            if (Schema::hasTable('notifications')) {
                DB::table('notifications')->where('notifiable_type', $admin->getMorphClass())
                    ->whereIn('notifiable_id', $tenantUserIds)->delete();
            }

            // Remove only the accounts shipped by DemoDataSeeder; keep real team members.
            $demoEmails = [
                'sarah.williams@demo.com', 'david.chen@demo.com', 'jessica.martinez@demo.com',
                'robert.taylor@demo.com', 'emily.nguyen@demo.com', 'lauren.mitchell@demo.com',
                'kevin.patel@demo.com', 'maria.santos@demo.com', 'james.cooper@demo.com',
            ];
            if (($tenant->custom_options['indian_demo_version'] ?? null) === 1) {
                foreach (range(1, 199) as $index) {
                    $demoEmails[] = sprintf('user%03d@bharat-demo.test', $index);
                }
            }
            $demoUsers = User::where('tenant_id', $tenantId)->whereKeyNot($admin->id)
                ->whereIn('email', $demoEmails)->pluck('id');
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->whereIn('user_id', $demoUsers)->delete();
            }
            User::where('tenant_id', $tenantId)->whereIn('id', $demoUsers)->delete();

            $options = $tenant->custom_options ?? [];
            $options['demo_data_loaded'] = false;
            $adminUpdates = [];
            if (in_array($admin->name, ['Marcus Johnson', 'Amanda Brooks'], true)) {
                $adminUpdates['name'] = 'Super Admin';
            }
            if ($resetCompanyProfile) {
                $options['workspace_profile_completed'] = false;
                $options['workspace_setup_completed'] = false;
                $tenant->fill(['name' => 'My Company', 'branding_name' => null, 'logo_path' => null]);
                $adminUpdates['onboarding_completed'] = false;
            }
            if ($adminUpdates !== []) {
                $admin->update($adminUpdates);
            }
            $tenant->custom_options = $options;
            $tenant->save();
            AuditLog::log('workspace.demo_data_removed', $tenant);
        });

        app(CacheService::class)->flushTenant($admin->tenant_id);
    }
}
