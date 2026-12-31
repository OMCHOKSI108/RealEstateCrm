<?php

// ─── Create lead_source_costs table ───
\Illuminate\Support\Facades\Schema::create('lead_source_costs', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('lead_source');
    $table->decimal('monthly_budget', 12, 2)->default(0);
    $table->timestamps();
    $table->unique(['tenant_id', 'lead_source']);
});
