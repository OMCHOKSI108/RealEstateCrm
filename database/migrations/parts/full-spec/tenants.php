<?php

// ─── Upgrade tenants table ───
\Illuminate\Support\Facades\Schema::table('tenants', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->string('logo_path')->nullable()->after(\App\Support\Constants::ENUM_EMAIL);
    $table->string('timezone', 50)->default('America/New_York')->after('plan');
    $table->string('currency', 3)->default('USD')->after('timezone');
    $table->string('date_format', 20)->default('M d, Y')->after('currency');
    $table->string('distribution_method', 30)->default(\App\Support\Constants::ENUM_ROUND_ROBIN)->after('date_format');
    $table->integer('claim_window_minutes')->default(3)->after('distribution_method');
    $table->integer('round_robin_index')->default(0)->after('claim_window_minutes');
    $table->boolean('timezone_restriction_enabled')->default(\false)->after('round_robin_index');
});
