<?php

// ─── Create sequence_steps table ───
\Illuminate\Support\Facades\Schema::create('sequence_steps', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('sequence_id')->constrained()->cascadeOnDelete();
    $table->integer('order')->default(1);
    $table->integer('delay_days')->default(1);
    $table->enum('action_type', [\App\Support\Constants::ENUM_SMS, \App\Support\Constants::ENUM_EMAIL, \App\Support\Constants::ENUM_CALL, \App\Support\Constants::ENUM_VOICEMAIL, \App\Support\Constants::ENUM_TASK, \App\Support\Constants::ENUM_DIRECT_MAIL]);
    $table->text('message_template')->nullable();
    $table->timestamps();
});
