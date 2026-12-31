<?php

// ─── Create buyers table ───
\Illuminate\Support\Facades\Schema::create(\App\Support\Constants::ENUM_BUYERS, function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('company')->nullable();
    $table->string('phone', 20)->nullable();
    $table->string(\App\Support\Constants::ENUM_EMAIL)->nullable();
    $table->decimal('max_purchase_price', 12, 2)->nullable();
    $table->json('preferred_property_types')->nullable();
    $table->json('preferred_zip_codes')->nullable();
    $table->json('preferred_states')->nullable();
    $table->json('asset_classes')->nullable();
    $table->integer('reliability_score')->default(100);
    $table->integer('total_deals_closed')->default(0);
    $table->text(\App\Support\Constants::ENUM_NOTES)->nullable();
    $table->timestamps();
});
