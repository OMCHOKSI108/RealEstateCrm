<?php

// ─── Create lead_claims table ───
\Illuminate\Support\Facades\Schema::create('lead_claims', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
    $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
    $table->boolean('claimed')->default(\false);
    $table->timestamps();
});
