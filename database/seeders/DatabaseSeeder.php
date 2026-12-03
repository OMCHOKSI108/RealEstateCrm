<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Seed essentials only. DemoWorkspaceSeeder is an explicit opt-in. */
    public function run(): void
    {
        $this->call(BaseSeeder::class);
    }
}
