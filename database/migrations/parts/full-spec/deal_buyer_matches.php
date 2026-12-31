<?php

// ─── Create deal_buyer_matches table ───
\Illuminate\Support\Facades\Schema::create('deal_buyer_matches', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('deal_id')->constrained()->cascadeOnDelete();
    $table->foreignId('buyer_id')->constrained()->cascadeOnDelete();
    $table->integer('match_score')->default(0);
    $table->timestamp('notified_at')->nullable();
    $table->timestamp('responded_at')->nullable();
    $table->string(\App\Support\Constants::ENUM_STATUS)->default(\App\Support\Constants::ENUM_PENDING);
    $table->timestamps();
    $table->unique(['deal_id', 'buyer_id']);
});
