<?php

// ─── Upgrade properties table ───
\Illuminate\Support\Facades\Schema::table(\App\Support\Constants::ENUM_PROPERTIES, function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->integer('square_footage')->nullable()->after('bathrooms');
    $table->integer('year_built')->nullable()->after('square_footage');
    $table->string('lot_size', 50)->nullable()->after('year_built');
    $table->decimal('maximum_allowable_offer', 12, 2)->nullable()->after(\App\Support\Constants::ENUM_OUR_OFFER);
    $table->enum(\App\Support\Constants::ENUM_CONDITION, [\App\Support\Constants::ENUM_EXCELLENT, \App\Support\Constants::ENUM_GOOD, \App\Support\Constants::ENUM_FAIR, \App\Support\Constants::ENUM_POOR, \App\Support\Constants::ENUM_DISTRESSED])->nullable()->after('maximum_allowable_offer');
    $table->json('distress_markers')->nullable()->after(\App\Support\Constants::ENUM_CONDITION);
});
