<?php

if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
    // Expand lead_source enum to include list_import
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE leads MODIFY COLUMN lead_source ENUM('cold_call','direct_mail','website','referral','driving_for_dollars','list_import','other') DEFAULT 'other'");
    // Expand status enum to full pipeline
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('new','prospecting','contacting','engaging','contacted','negotiating','offer_presented','under_contract','dispositions','assigned','closing','closed','closed_won','closed_lost','dead') DEFAULT 'new'");
} elseif (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE leads ALTER COLUMN lead_source TYPE VARCHAR(100)");
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE leads ALTER COLUMN status TYPE VARCHAR(100)");
}
