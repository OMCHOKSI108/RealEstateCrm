<?php

// ─── Upgrade deals table ───
\Illuminate\Support\Facades\Schema::table(\App\Support\Constants::ENUM_DEALS, function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->decimal('earnest_money', 12, 2)->nullable()->after('assignment_fee');
    $table->integer('inspection_period_days')->nullable()->after('earnest_money');
    $table->date('due_diligence_end_date')->nullable()->after('contract_date');
});
