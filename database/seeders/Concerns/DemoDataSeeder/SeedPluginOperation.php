<?php

namespace Database\Seeders\Concerns\DemoDataSeeder;

trait SeedPluginOperation
{
    private function seedPlugin($tenantId)
    {
        // ── HelloWorld plugin ──
        \App\Models\Plugin::firstOrCreate(['slug' => 'hello-world'], ['tenant_id' => $tenantId, 'name' => 'Hello World', 'version' => '1.0.0', 'author' => 'CRM Team', 'description' => 'A sample plugin demonstrating the plugin API.', 'is_active' => true, 'installed_at' => now()->subMonths(6)->toDateString()]);
    }
}
