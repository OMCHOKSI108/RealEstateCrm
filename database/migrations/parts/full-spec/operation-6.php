<?php

// Expand deal stage enum to full pipeline
if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE deals MODIFY COLUMN stage ENUM('new_lead','prospecting','contacting','engaging','contacted','offer_made','offer_presented','negotiating','under_contract','dispositions','assigned','closing','closed_won','closed_lost') DEFAULT 'new_lead'");
} elseif (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE deals ALTER COLUMN stage TYPE VARCHAR(50)");
}
