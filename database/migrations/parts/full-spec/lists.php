<?php

// ─── Create lists table (for CSV import / list stacking) ───
\Illuminate\Support\Facades\Schema::create('lists', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->string(\App\Support\Constants::ENUM_TYPE, 50)->default(\App\Support\Constants::ENUM_CUSTOM);
    $table->integer('record_count')->default(0);
    $table->timestamp('imported_at')->nullable();
    $table->timestamps();
});
