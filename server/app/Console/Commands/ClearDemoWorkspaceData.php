<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class ClearDemoWorkspaceData extends Command
{
    protected $signature = 'crm:clear-demo-data
        {--tenant=* : IDs of explicitly marked demo workspaces to clear}
        {--all-demo : Select every explicitly marked demo workspace}
        {--force : Apply deletion; without this option only show the affected workspaces}';
    protected $description = 'Clear business records and sample teammates from demo workspaces; keep administrators, real users, and company settings';
    public function handle(DemoWorkspaceService $demo): int
    {
        $ids = $this->option('tenant');
        if (!$this->option('all-demo') && empty($ids)) {
            $this->error('Choose --tenant=ID or --all-demo. Run without --force to preview.');
            return self::FAILURE;
        }
        $tenants = Tenant::query()->when(!empty($ids), fn($query) => $query->whereIn('id', $ids))->get();
        if (!empty($ids) && ($tenants->count() !== count(array_unique($ids)) || $tenants->contains(fn($tenant) => !$tenant->hasDemoWorkspaceData()))) {
            $this->error('Every selected tenant must exist and be explicitly identified as a demo workspace. No records changed.');
            return self::FAILURE;
        }
        $tenants = $tenants->filter(fn($tenant) => $tenant->hasDemoWorkspaceData());
        if ($tenants->isEmpty()) {
            $this->info('No demo workspaces found. No records changed.');
            return self::SUCCESS;
        }
        $this->table(['ID', 'Demo workspace', 'Leads', 'Deals', 'Properties', 'Buyers'], $tenants->map(fn($tenant) => [$tenant->id, $tenant->name, ...collect([\App\Support\Constants::ENUM_LEADS, \App\Support\Constants::ENUM_DEALS, \App\Support\Constants::ENUM_PROPERTIES, \App\Support\Constants::ENUM_BUYERS])->map(fn($table) => DB::table($table)->where('tenant_id', $tenant->id)->count())->all()])->all());
        $this->warn('This clears ALL business records in these demo workspaces, including manually added records. Administrators, real team accounts, and company settings are preserved.');
        if (!$this->option('force')) {
            $this->info('Preview only. Add --force to apply this cleanup.');
            return self::SUCCESS;
        }
        // Validate every administrator before starting the first workspace deletion.
        $admins = [];
        foreach ($tenants as $tenant) {
            $admin = User::with(['tenant', 'role'])->where('tenant_id', $tenant->id)->whereHas('role', fn($query) => $query->where('name', \App\Support\Constants::ENUM_ADMIN))->oldest('id')->first();
            if (!$admin) {
                $this->error("Workspace {$tenant->id} has no administrator. No records changed.");
                return self::FAILURE;
            }
            $admins[] = $admin;
        }
        foreach ($admins as $admin) {
            $demo->clear($admin, resetCompanyProfile: false);
            $this->info("Cleared demo records in workspace {$admin->tenant_id}.");
        }
        return self::SUCCESS;
    }
}
