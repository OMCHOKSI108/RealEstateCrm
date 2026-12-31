<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

use Illuminate\Support\Facades\DB;

trait RedistributeUpdatePropertiescreatedattomatchtheirleadsOperation
{
    private function redistributeUpdatePropertiescreatedattomatchtheirleads()
    {
        // Correlated subqueries work on PostgreSQL, MySQL and SQLite.
        DB::table('properties')->whereExists(function ($query) {
            $query->selectRaw('1')->from('leads')->whereColumn('leads.id', 'properties.lead_id');
        })->update([
            'created_at' => DB::table('leads')->select('created_at')->whereColumn('leads.id', 'properties.lead_id'),
            'updated_at' => DB::table('leads')->select('updated_at')->whereColumn('leads.id', 'properties.lead_id'),
        ]);
        $this->command?->info('Demo data redistributed across Oct 2025 - Mar 2026.');
    }
}
