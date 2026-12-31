<?php

// ─── Upgrade leads table ───
\Illuminate\Support\Facades\Schema::table(\App\Support\Constants::ENUM_LEADS, function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->integer('motivation_score')->default(0)->after('temperature');
    $table->boolean(\App\Support\Constants::ENUM_DO_NOT_CONTACT)->default(\false)->after('motivation_score');
    $table->string('timezone', 50)->nullable()->after(\App\Support\Constants::ENUM_DO_NOT_CONTACT);
});
