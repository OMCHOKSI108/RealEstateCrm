<?php

// ─── Upgrade activities table ───
if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE activities MODIFY COLUMN type ENUM('call','sms','email','note','meeting','voicemail','direct_mail','stage_change') DEFAULT 'note'");
} elseif (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE activities ALTER COLUMN type TYPE VARCHAR(50)");
}
