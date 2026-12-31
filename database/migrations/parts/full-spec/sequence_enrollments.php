<?php

// ─── Create sequence_enrollments table ───
\Illuminate\Support\Facades\Schema::create('sequence_enrollments', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignId('sequence_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
    $table->integer('current_step')->default(0);
    $table->timestamp('last_step_at')->nullable();
    $table->enum(\App\Support\Constants::ENUM_STATUS, [\App\Support\Constants::ENUM_ACTIVE, \App\Support\Constants::ENUM_PAUSED, \App\Support\Constants::ENUM_COMPLETED, \App\Support\Constants::ENUM_CANCELLED])->default(\App\Support\Constants::ENUM_ACTIVE);
    $table->timestamps();
    $table->unique(['sequence_id', 'lead_id']);
});
