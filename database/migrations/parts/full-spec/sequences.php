<?php

// ─── Create sequences table (drip sequences) ───
\Illuminate\Support\Facades\Schema::create('sequences', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->boolean('is_active')->default(\true);
    $table->timestamps();
});
