<?php

// ─── Create list_leads pivot table ───
\Illuminate\Support\Facades\Schema::create('list_leads', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('list_id')->constrained()->cascadeOnDelete();
    $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->timestamps();
    $table->unique(['list_id', 'lead_id']);
});
